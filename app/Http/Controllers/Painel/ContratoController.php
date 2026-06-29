<?php

namespace App\Http\Controllers\Painel;

use App\Jobs\GenerateContratoPdfJob;
use App\Support\ProcessingStatus;
use App\Enums\ComissaoStatusPagamento;
use App\Enums\ContratoStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Contratos\ContratoRequest;
use App\Models\Comissao;
use App\Models\Contrato;
use App\Models\Proposta;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContratoController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Contrato::class);

        $contratos = Contrato::query()
            ->with('proposta.lead')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('painel.contratos.index', [
            'contratos' => $contratos,
            'statuses' => ContratoStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Contrato::class);

        $proposta = $request->filled('proposta_id')
            ? Proposta::query()->with(['lead', 'imovel'])->find($request->integer('proposta_id'))
            : null;

        return view('painel.contratos.create', [
            'proposta' => $proposta,
            'propostas' => Proposta::query()->where('status', 'aceita')->with('lead')->latest()->limit(50)->get(),
        ]);
    }

    public function store(ContratoRequest $request): RedirectResponse
    {
        $this->authorize('create', Contrato::class);

        $contrato = Contrato::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'proposta_id' => $request->input('proposta_id'),
            'tipo' => $request->enum('tipo', \App\Enums\ContratoTipo::class),
            'status' => $request->enum('status', ContratoStatus::class) ?? ContratoStatus::Rascunho,
            'campos_dinamicos' => $request->camposDinamicos(),
            'inicio' => $request->date('inicio'),
            'fim' => $request->date('fim'),
        ]);

        return redirect()->route('painel.contratos.show', $contrato)->with('status', 'Contrato criado.');
    }

    public function show(Contrato $contrato): View
    {
        $this->authorize('view', $contrato);
        $contrato->load(['proposta.lead', 'proposta.imovel', 'comissoes.corretor']);

        return view('painel.contratos.show', [
            'contrato' => $contrato,
            'statuses' => ContratoStatus::cases(),
        ]);
    }

    public function updateStatus(Request $request, Contrato $contrato): RedirectResponse
    {
        $this->authorize('update', $contrato);

        $request->validate(['status' => ['required', Rule::enum(ContratoStatus::class)]]);

        $contrato->update(['status' => $request->enum('status', ContratoStatus::class)]);

        return back()->with('status', 'Status do contrato atualizado.');
    }

    public function pdf(Contrato $contrato): Response|RedirectResponse
    {
        $this->authorize('view', $contrato);

        if ($contrato->pdf_path && MediaStorage::disk()->exists($contrato->pdf_path)) {
            return response(MediaStorage::disk()->get($contrato->pdf_path), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="contrato-'.$contrato->id.'.pdf"',
            ]);
        }

        if (config('queue.default') === 'sync') {
            GenerateContratoPdfJob::dispatchSync($contrato->id, TenantContext::id());
        } else {
            ProcessingStatus::markPdfGenerating('contrato', $contrato->id);
            GenerateContratoPdfJob::dispatch($contrato->id, TenantContext::id());

            return back()->with('status', 'PDF em processamento. Atualize a página em instantes.');
        }

        $contrato->refresh();

        if ($contrato->pdf_path && MediaStorage::disk()->exists($contrato->pdf_path)) {
            return response(MediaStorage::disk()->get($contrato->pdf_path), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="contrato-'.$contrato->id.'.pdf"',
            ]);
        }

        return back()->with('status', 'Não foi possível gerar o PDF.');
    }

    public function gerarComissao(Contrato $contrato, Request $request): RedirectResponse
    {
        $this->authorize('update', $contrato);
        $this->authorize('create', Comissao::class);

        $request->validate([
            'corretor_id' => ['required', 'exists:users,id'],
            'percentual' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $valorBase = (float) ($contrato->campos_dinamicos['valor'] ?? 0);
        $percentual = (float) $request->input('percentual');

        Comissao::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'contrato_id' => $contrato->id,
            'corretor_id' => $request->integer('corretor_id'),
            'valor' => round($valorBase * ($percentual / 100), 2),
            'percentual' => $percentual,
            'status_pagamento' => ComissaoStatusPagamento::Pendente,
            'vencimento' => now()->addDays(30),
        ]);

        return back()->with('status', 'Comissão gerada a partir do contrato.');
    }

    public function destroy(Contrato $contrato): RedirectResponse
    {
        $this->authorize('delete', $contrato);

        if ($contrato->pdf_path) {
            MediaStorage::disk()->delete($contrato->pdf_path);
        }

        $contrato->delete();

        return redirect()->route('painel.contratos.index')->with('status', 'Contrato removido.');
    }
}
