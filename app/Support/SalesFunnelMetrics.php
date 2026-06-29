<?php

namespace App\Support;

use App\Models\Contrato;
use App\Models\Lead;
use App\Models\Proposta;
use App\Models\User;
use App\Models\Visita;
use App\Services\TenantContext;
use App\Support\CorretorVisibility;
use Illuminate\Support\Collection;

class SalesFunnelMetrics
{
    /**
     * @return array<string, mixed>
     */
    public static function forUser(User $user): array
    {
        $leadQuery = CorretorVisibility::scope(Lead::query(), $user);
        $imobiliariaId = TenantContext::id();

        $totalLeads = (clone $leadQuery)->count();
        $comVisita = (clone $leadQuery)->whereHas('visitas')->count();
        $comProposta = (clone $leadQuery)->whereHas('propostas')->count();
        $fechados = (clone $leadQuery)->where('estagio', 'fechado')->count();

        $contratos = $imobiliariaId
            ? Contrato::query()->where('imobiliaria_id', $imobiliariaId)->count()
            : 0;

        $tempoMedioHoras = self::averageLeadToCloseHours($leadQuery);

        return [
            'leads' => $totalLeads,
            'visitas' => $comVisita,
            'propostas' => $comProposta,
            'fechados' => $fechados,
            'contratos' => $contratos,
            'taxa_visita' => $totalLeads > 0 ? round(($comVisita / $totalLeads) * 100, 1) : 0,
            'taxa_proposta' => $totalLeads > 0 ? round(($comProposta / $totalLeads) * 100, 1) : 0,
            'taxa_fechamento' => $totalLeads > 0 ? round(($fechados / $totalLeads) * 100, 1) : 0,
            'tempo_medio_fechamento_horas' => $tempoMedioHoras,
            'etapas' => [
                ['nome' => 'Leads', 'total' => $totalLeads],
                ['nome' => 'Com visita', 'total' => $comVisita],
                ['nome' => 'Com proposta', 'total' => $comProposta],
                ['nome' => 'Fechados', 'total' => $fechados],
                ['nome' => 'Contratos', 'total' => $contratos],
            ],
        ];
    }

    private static function averageLeadToCloseHours($leadQuery): ?float
    {
        /** @var Collection<int, Lead> $fechados */
        $fechados = (clone $leadQuery)
            ->where('estagio', 'fechado')
            ->whereNotNull('created_at')
            ->latest('updated_at')
            ->limit(50)
            ->get(['created_at', 'updated_at']);

        if ($fechados->isEmpty()) {
            return null;
        }

        $totalHours = $fechados->sum(fn (Lead $l) => $l->created_at?->diffInHours($l->updated_at) ?? 0);

        return round($totalHours / $fechados->count(), 1);
    }
}
