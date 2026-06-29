<?php

namespace App\Http\Controllers\Painel;

use App\Enums\LeadEstagio;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\CorretorVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadPollingController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);

        $since = $request->date('since') ?? now()->subMinutes(5);

        $baseQuery = CorretorVisibility::scope(Lead::query(), $request->user());

        $novosLeads = (clone $baseQuery)
            ->where('estagio', LeadEstagio::Novo)
            ->where('created_at', '>', $since)
            ->count();

        $atualizados = (clone $baseQuery)
            ->where('updated_at', '>', $since)
            ->with(['imovel'])
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get()
            ->map(fn (Lead $lead) => [
                'id' => $lead->id,
                'nome' => $lead->nome,
                'estagio' => $lead->estagio->value,
                'imovel_titulo' => $lead->imovel?->titulo,
                'update_url' => route('painel.leads.estagio', $lead),
                'show_url' => route('painel.leads.show', $lead),
                'can_update' => $request->user()->can('update', $lead),
            ]);

        return response()->json([
            'novos_leads' => $novosLeads,
            'atualizados' => $atualizados,
            'server_time' => now()->toIso8601String(),
        ]);
    }
}
