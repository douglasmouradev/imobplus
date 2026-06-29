<?php

namespace App\Http\Controllers\Painel;

use App\Enums\ComissaoStatusPagamento;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comissoes\ComissaoRequest;
use App\Models\Comissao;
use App\Models\Contrato;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComissaoController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Comissao::class);

        $comissoes = CorretorVisibility::scope(Comissao::query(), $request->user())
            ->with(['corretor', 'contrato'])
            ->when($request->filled('status'), fn ($q) => $q->where('status_pagamento', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $totais = CorretorVisibility::scope(Comissao::query(), $request->user())
            ->selectRaw('status_pagamento, sum(valor) as total')
            ->groupBy('status_pagamento')
            ->pluck('total', 'status_pagamento');

        return view('painel.comissoes.index', [
            'comissoes' => $comissoes,
            'totais' => $totais,
            'statuses' => ComissaoStatusPagamento::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Comissao::class);

        return view('painel.comissoes.create', [
            'corretores' => User::query()
                ->where('imobiliaria_id', TenantContext::id())
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente', 'corretor']))
                ->orderBy('name')
                ->get(),
            'contratos' => Contrato::query()->where('status', 'ativo')->latest()->get(['id', 'tipo']),
        ]);
    }

    public function store(ComissaoRequest $request): RedirectResponse
    {
        $this->authorize('create', Comissao::class);

        $comissao = Comissao::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'corretor_id' => $request->integer('corretor_id'),
            'contrato_id' => $request->input('contrato_id'),
            'valor' => $request->input('valor'),
            'percentual' => $request->input('percentual'),
            'vencimento' => $request->date('vencimento'),
            'status_pagamento' => $request->enum('status_pagamento', ComissaoStatusPagamento::class) ?? ComissaoStatusPagamento::Pendente,
        ]);

        return redirect()->route('painel.comissoes.index')->with('status', 'Comissão registrada.');
    }

    public function marcarPago(Comissao $comissao): RedirectResponse
    {
        $this->authorize('update', $comissao);

        $comissao->update([
            'status_pagamento' => ComissaoStatusPagamento::Pago,
            'pago_em' => now(),
        ]);

        return back()->with('status', 'Comissão marcada como paga.');
    }

    public function destroy(Comissao $comissao): RedirectResponse
    {
        $this->authorize('delete', $comissao);
        $comissao->delete();

        return back()->with('status', 'Comissão removida.');
    }
}
