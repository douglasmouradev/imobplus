<?php

namespace App\Http\Controllers\Painel;

use App\Enums\LeadEstagio;
use App\Enums\StatusImovel;
use App\Http\Controllers\Controller;
use App\Models\Comissao;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use App\Support\CsvExporter;
use App\Support\SalesFunnelMetrics;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RelatorioController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $imobiliaria = TenantContext::get();

        $leadQuery = CorretorVisibility::scope(Lead::query(), $user);
        $imovelQuery = CorretorVisibility::scope(Imovel::query(), $user);

        $corretores = User::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'corretor'))
            ->withCount([
                'leads as leads_fechados' => fn ($q) => $q->where('estagio', LeadEstagio::Fechado),
                'imoveis as imoveis_ativos' => fn ($q) => $q->where('status', StatusImovel::Disponivel),
            ])
            ->orderByDesc('leads_fechados')
            ->get();

        $imoveisParados = (clone $imovelQuery)
            ->where('status', StatusImovel::Disponivel)
            ->where('updated_at', '<', now()->subDays(30))
            ->with('corretor')
            ->orderBy('updated_at')
            ->limit(10)
            ->get();

        $conversao = collect(LeadEstagio::cases())->map(fn (LeadEstagio $e) => [
            'estagio' => $e->label(),
            'total' => (clone $leadQuery)->where('estagio', $e)->count(),
        ]);

        return view('painel.relatorios.index', [
            'corretores' => $corretores,
            'imoveisParados' => $imoveisParados,
            'conversao' => $conversao,
            'funil' => SalesFunnelMetrics::forUser($user),
        ]);
    }

    public function exportLeads(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Lead::class);

        $leads = CorretorVisibility::scope(Lead::query(), $request->user())
            ->with(['corretor', 'imovel'])
            ->latest()
            ->get();

        $rows = $leads->map(fn (Lead $l) => [
            $l->id,
            $l->nome,
            $l->email,
            $l->telefone,
            $l->origem->label(),
            $l->estagio->label(),
            $l->corretor?->name,
            $l->imovel?->titulo,
            $l->created_at?->format('d/m/Y H:i'),
        ]);

        return CsvExporter::download(
            $rows,
            ['ID', 'Nome', 'E-mail', 'Telefone', 'Origem', 'Estágio', 'Corretor', 'Imóvel', 'Criado em'],
            'leads-'.now()->format('Y-m-d').'.csv',
        );
    }

    public function exportImoveis(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Imovel::class);

        $imoveis = CorretorVisibility::scope(Imovel::query(), $request->user())
            ->with('corretor')
            ->latest()
            ->get();

        $rows = $imoveis->map(fn (Imovel $i) => [
            $i->id,
            $i->titulo,
            $i->tipo->label(),
            $i->finalidade->label(),
            $i->status->label(),
            number_format((float) $i->valor, 2, ',', '.'),
            $i->cidade,
            $i->bairro,
            $i->corretor?->name,
            $i->publicado_em?->format('d/m/Y'),
        ]);

        return CsvExporter::download(
            $rows,
            ['ID', 'Título', 'Tipo', 'Finalidade', 'Status', 'Valor', 'Cidade', 'Bairro', 'Corretor', 'Publicado'],
            'imoveis-'.now()->format('Y-m-d').'.csv',
        );
    }

    public function exportComissoes(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Comissao::class);

        $comissoes = Comissao::query()
            ->where('imobiliaria_id', TenantContext::id())
            ->with(['contrato', 'corretor'])
            ->latest()
            ->get();

        $rows = $comissoes->map(fn (Comissao $c) => [
            $c->id,
            $c->corretor?->name,
            number_format((float) $c->valor, 2, ',', '.'),
            $c->status_pagamento->label(),
            $c->contrato?->id,
            $c->created_at?->format('d/m/Y'),
        ]);

        return CsvExporter::download(
            $rows,
            ['ID', 'Corretor', 'Valor', 'Status', 'Contrato', 'Criado em'],
            'comissoes-'.now()->format('Y-m-d').'.csv',
        );
    }
}
