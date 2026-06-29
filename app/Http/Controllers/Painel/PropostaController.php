<?php

namespace App\Http\Controllers\Painel;

use App\Jobs\GeneratePropostaPdfJob;
use App\Support\ProcessingStatus;
use App\Enums\LeadEstagio;
use App\Enums\PropostaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Propostas\PropostaRequest;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Proposta;
use App\Services\TenantContext;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropostaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Proposta::class);

        $propostas = Proposta::query()
            ->with(['imovel', 'lead'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('painel.propostas.index', [
            'propostas' => $propostas,
            'statuses' => PropostaStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Proposta::class);

        return view('painel.propostas.create', [
            'imoveis' => Imovel::query()->orderBy('titulo')->get(['id', 'titulo', 'valor']),
            'leads' => Lead::query()->orderBy('nome')->get(['id', 'nome', 'imovel_id']),
            'selectedLeadId' => $request->integer('lead_id') ?: null,
            'selectedImovelId' => $request->integer('imovel_id') ?: null,
        ]);
    }

    public function store(PropostaRequest $request): RedirectResponse
    {
        $this->authorize('create', Proposta::class);

        $negociacao = [];
        if ($request->filled('observacao')) {
            $negociacao[] = [
                'em' => now()->toIso8601String(),
                'usuario' => $request->user()->name,
                'texto' => $request->string('observacao')->toString(),
            ];
        }

        $proposta = Proposta::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'imovel_id' => $request->integer('imovel_id'),
            'lead_id' => $request->integer('lead_id'),
            'valor_proposto' => $request->input('valor_proposto'),
            'status' => $request->enum('status', PropostaStatus::class) ?? PropostaStatus::Rascunho,
            'negociacao' => $negociacao,
        ]);

        Lead::query()->whereKey($proposta->lead_id)->update(['estagio' => LeadEstagio::Proposta]);

        return redirect()->route('painel.propostas.show', $proposta)->with('status', 'Proposta registrada.');
    }

    public function show(Proposta $proposta): View
    {
        $this->authorize('view', $proposta);
        $proposta->load(['imovel', 'lead', 'contrato']);

        return view('painel.propostas.show', [
            'proposta' => $proposta,
            'statuses' => PropostaStatus::cases(),
            'pdfGenerating' => ProcessingStatus::isPdfGenerating('proposta', $proposta->id),
        ]);
    }

    public function updateStatus(Request $request, Proposta $proposta): RedirectResponse
    {
        $this->authorize('update', $proposta);

        $request->validate([
            'status' => ['required', Rule::enum(PropostaStatus::class)],
            'observacao' => ['nullable', 'string', 'max:2000'],
        ]);

        $status = $request->enum('status', PropostaStatus::class);
        $negociacao = $proposta->negociacao ?? [];

        if ($request->filled('observacao')) {
            $negociacao[] = [
                'em' => now()->toIso8601String(),
                'usuario' => $request->user()->name,
                'texto' => $request->string('observacao')->toString(),
            ];
        }

        $proposta->update([
            'status' => $status,
            'negociacao' => $negociacao,
        ]);

        if ($status === PropostaStatus::Aceita) {
            Lead::query()->whereKey($proposta->lead_id)->update(['estagio' => LeadEstagio::Fechado]);
        }

        return back()->with('status', 'Status da proposta atualizado.');
    }

    public function pdf(Proposta $proposta): Response|RedirectResponse
    {
        $this->authorize('view', $proposta);

        if ($proposta->pdf_path && MediaStorage::disk()->exists($proposta->pdf_path)) {
            return response(MediaStorage::disk()->get($proposta->pdf_path), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="proposta-'.$proposta->id.'.pdf"',
            ]);
        }

        if (config('queue.default') === 'sync') {
            GeneratePropostaPdfJob::dispatchSync($proposta->id, TenantContext::id());
        } else {
            ProcessingStatus::markPdfGenerating('proposta', $proposta->id);
            GeneratePropostaPdfJob::dispatch($proposta->id, TenantContext::id());

            return back()->with('status', 'PDF em processamento. Atualize a página em instantes.');
        }

        $proposta->refresh();

        if ($proposta->pdf_path && MediaStorage::disk()->exists($proposta->pdf_path)) {
            return response(MediaStorage::disk()->get($proposta->pdf_path), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="proposta-'.$proposta->id.'.pdf"',
            ]);
        }

        return back()->with('status', 'Não foi possível gerar o PDF.');
    }

    public function destroy(Proposta $proposta): RedirectResponse
    {
        $this->authorize('delete', $proposta);

        if ($proposta->pdf_path) {
            MediaStorage::disk()->delete($proposta->pdf_path);
        }

        $proposta->delete();

        return redirect()->route('painel.propostas.index')->with('status', 'Proposta removida.');
    }
}
