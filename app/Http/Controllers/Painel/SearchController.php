<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Proposta;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:80'],
        ]);

        $user = $request->user();
        $term = '%'.$request->string('q').'%';
        $limit = 5;

        $imoveis = CorretorVisibility::scope(Imovel::query(), $user)
            ->where(function ($q) use ($term) {
                $q->where('titulo', 'like', $term)
                    ->orWhere('cidade', 'like', $term)
                    ->orWhere('bairro', 'like', $term);
            })
            ->latest()
            ->limit($limit)
            ->get(['id', 'titulo', 'slug'])
            ->map(fn (Imovel $i) => [
                'type' => 'imovel',
                'label' => $i->titulo,
                'url' => route('painel.imoveis.show', $i),
            ]);

        $leads = CorretorVisibility::scope(Lead::query(), $user)
            ->where(function ($q) use ($term) {
                $q->where('nome', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('telefone', 'like', $term);
            })
            ->latest()
            ->limit($limit)
            ->get(['id', 'nome'])
            ->map(fn (Lead $l) => [
                'type' => 'lead',
                'label' => $l->nome,
                'url' => route('painel.leads.show', $l),
            ]);

        $clientes = CorretorVisibility::scope(Cliente::query(), $user)
            ->where(function ($q) use ($term) {
                $q->where('nome', 'like', $term)
                    ->orWhere('email', 'like', $term);
            })
            ->latest()
            ->limit($limit)
            ->get(['id', 'nome'])
            ->map(fn (Cliente $c) => [
                'type' => 'cliente',
                'label' => $c->nome,
                'url' => route('painel.clientes.show', $c),
            ]);

        $propostas = collect();
        if ($user->can('viewAny', Proposta::class)) {
            $propostas = Proposta::query()
                ->where('imobiliaria_id', TenantContext::id())
                ->whereHas('lead', fn ($q) => $q->where('nome', 'like', $term))
                ->latest()
                ->limit(3)
                ->get(['id'])
                ->map(fn (Proposta $p) => [
                    'type' => 'proposta',
                    'label' => 'Proposta #'.$p->id,
                    'url' => route('painel.propostas.show', $p),
                ]);
        }

        $shortcuts = collect();
        if (str_contains(mb_strtolower($request->string('q')), 'novo')) {
            if ($user->can('create', Imovel::class)) {
                $shortcuts->push(['type' => 'atalho', 'label' => 'Novo imóvel', 'url' => route('painel.imoveis.create')]);
            }
            if ($user->can('create', Lead::class)) {
                $shortcuts->push(['type' => 'atalho', 'label' => 'Novo lead', 'url' => route('painel.leads.create')]);
            }
        }

        return response()->json([
            'results' => $shortcuts
                ->concat($imoveis)
                ->concat($leads)
                ->concat($clientes)
                ->concat($propostas)
                ->values(),
            'imobiliaria' => TenantContext::get()?->nome,
        ]);
    }
}
