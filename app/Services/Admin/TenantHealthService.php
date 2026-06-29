<?php

namespace App\Services\Admin;

use App\Enums\LeadEstagio;
use App\Models\AiUsageLog;
use App\Models\Imobiliaria;
use App\Models\Lead;
use App\Models\Visita;
use Illuminate\Support\Facades\DB;

class TenantHealthService
{
    /**
     * @return array<string, mixed>
     */
    public function snapshot(Imobiliaria $imobiliaria): array
    {
        $leadsAbertos = Lead::withoutGlobalScopes()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereNotIn('estagio', [LeadEstagio::Fechado->value, LeadEstagio::Perdido->value])
            ->count();

        $leadsSemResposta = Lead::withoutGlobalScopes()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->where('estagio', LeadEstagio::Novo)
            ->where('created_at', '<', now()->subHours(config('imobplus.lead_sla_hours', 24)))
            ->count();

        $ultimoLogin = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->where('users.imobiliaria_id', $imobiliaria->id)
            ->max('sessions.last_activity');

        $visitasProximas = Visita::withoutGlobalScopes()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->where('agendada_para', '>=', now())
            ->where('agendada_para', '<=', now()->addDays(7))
            ->count();

        $aiUsage = AiUsageLog::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        return [
            'leads_abertos' => $leadsAbertos,
            'leads_sem_resposta' => $leadsSemResposta,
            'ultimo_login' => $ultimoLogin ? now()->createFromTimestamp($ultimoLogin) : null,
            'visitas_proximas' => $visitasProximas,
            'ai_requests_30d' => $aiUsage,
            'dominio_verificado' => filled($imobiliaria->dominio_custom_verified_at),
            'score' => $this->healthScore($leadsSemResposta, $ultimoLogin, $imobiliaria->ativo),
        ];
    }

    private function healthScore(int $leadsSemResposta, ?int $ultimoLogin, bool $ativo): int
    {
        $score = 100;

        if (! $ativo) {
            return 0;
        }

        if ($leadsSemResposta > 0) {
            $score -= min(40, $leadsSemResposta * 10);
        }

        if (! $ultimoLogin || $ultimoLogin < now()->subDays(14)->timestamp) {
            $score -= 25;
        } elseif ($ultimoLogin < now()->subDays(7)->timestamp) {
            $score -= 10;
        }

        return max(0, $score);
    }
}
