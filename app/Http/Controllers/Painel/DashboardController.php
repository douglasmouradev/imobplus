<?php

namespace App\Http\Controllers\Painel;

use App\Enums\LeadEstagio;
use App\Enums\StatusImovel;
use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Support\CorretorVisibility;
use App\Support\OnboardingChecklist;
use App\Support\DashboardCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $imobiliaria = $user->imobiliaria;
        $ttl = (int) config('imobplus.dashboard_cache_ttl', 60);

        $cached = Cache::remember(
            DashboardCache::key($imobiliaria->id, $user->id),
            $ttl,
            fn () => $this->buildCacheableMetrics($user, $imobiliaria),
        );

        return view('painel.dashboard', $this->presentMetrics($cached, $user));
    }

    /**
     * Dados serializáveis para cache (sem Collections nem modelos Eloquent).
     *
     * @return array<string, mixed>
     */
    private function buildCacheableMetrics(User $user, $imobiliaria): array
    {
        $metrics = $this->buildMetrics($user, $imobiliaria);

        return [
            'imoveisAtivos' => $metrics['imoveisAtivos'],
            'imoveisTotal' => $metrics['imoveisTotal'],
            'leadsAbertos' => $metrics['leadsAbertos'],
            'clientesTotal' => $metrics['clientesTotal'],
            'funilLeads' => $metrics['funilLeads']->all(),
            'maxFunil' => $metrics['maxFunil'],
            'leadsPorOrigem' => $metrics['leadsPorOrigem']->all(),
            'imoveisPorStatus' => $metrics['imoveisPorStatus']->all(),
            'alertasPlano' => $metrics['alertasPlano'],
            'onboarding' => $metrics['onboarding'],
            'onboardingProgress' => $metrics['onboardingProgress'],
        ];
    }

    /**
     * @param  array<string, mixed>  $cached
     * @return array<string, mixed>
     */
    private function presentMetrics(array $cached, User $user): array
    {
        return [
            ...$cached,
            'funilLeads' => collect($cached['funilLeads'] ?? []),
            'leadsPorOrigem' => collect($cached['leadsPorOrigem'] ?? []),
            'imoveisPorStatus' => collect($cached['imoveisPorStatus'] ?? []),
            'estagios' => LeadEstagio::cases(),
            'recentes' => CorretorVisibility::scope(Imovel::query(), $user)
                ->with(['corretor', 'fotos'])
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMetrics(User $user, $imobiliaria): array
    {
        $plano = $imobiliaria?->plano;

        $imovelQuery = CorretorVisibility::scope(Imovel::query(), $user);
        $leadQuery = CorretorVisibility::scope(Lead::query(), $user);
        $clienteQuery = CorretorVisibility::scope(Cliente::query(), $user);

        $imoveisTotal = (clone $imovelQuery)->count();
        $limiteImoveis = $plano?->limite_imoveis;
        $usuariosTotal = $imobiliaria ? User::query()->where('imobiliaria_id', $imobiliaria->id)->count() : 0;
        $limiteUsuarios = $plano?->limite_usuarios;

        $funilLeads = collect(LeadEstagio::cases())->mapWithKeys(function (LeadEstagio $estagio) use ($leadQuery) {
            $total = (clone $leadQuery)->where('estagio', $estagio->value)->count();

            return [$estagio->value => $total];
        });

        $maxFunil = max(1, $funilLeads->max() ?? 1);

        $leadsPorOrigem = (clone $leadQuery)
            ->selectRaw('origem, count(*) as total')
            ->groupBy('origem')
            ->pluck('total', 'origem');

        $imoveisPorStatus = (clone $imovelQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'imoveisAtivos' => (clone $imovelQuery)->where('status', StatusImovel::Disponivel)->count(),
            'imoveisTotal' => $imoveisTotal,
            'leadsAbertos' => (clone $leadQuery)->whereNotIn('estagio', ['fechado', 'perdido'])->count(),
            'clientesTotal' => (clone $clienteQuery)->count(),
            'funilLeads' => $funilLeads,
            'maxFunil' => $maxFunil,
            'leadsPorOrigem' => $leadsPorOrigem,
            'imoveisPorStatus' => $imoveisPorStatus,
            'estagios' => LeadEstagio::cases(),
            'recentes' => (clone $imovelQuery)
                ->with(['corretor', 'fotos'])
                ->latest()
                ->limit(5)
                ->get(),
            'alertasPlano' => array_values(array_filter([
                $limiteImoveis ? [
                    'tipo' => 'imoveis',
                    'usado' => $imoveisTotal,
                    'limite' => $limiteImoveis,
                    'percentual' => (int) round(($imoveisTotal / $limiteImoveis) * 100),
                ] : null,
                $limiteUsuarios ? [
                    'tipo' => 'usuarios',
                    'usado' => $usuariosTotal,
                    'limite' => $limiteUsuarios,
                    'percentual' => (int) round(($usuariosTotal / $limiteUsuarios) * 100),
                ] : null,
            ])),
            'onboarding' => ($onboarding = OnboardingChecklist::items($user, $imobiliaria)),
            'onboardingProgress' => OnboardingChecklist::progress($onboarding),
        ];
    }
}
