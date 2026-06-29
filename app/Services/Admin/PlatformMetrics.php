<?php

namespace App\Services\Admin;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Plano;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlatformMetrics
{
    /**
     * @return array<string, mixed>
     */
    public function snapshot(): array
    {
        $imobiliariasAtivas = Imobiliaria::query()->where('ativo', true)->count();
        $imobiliariasTotal = Imobiliaria::query()->count();

        $assinaturasAtivas = DB::table('subscriptions')
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->count();

        $emTrial = Imobiliaria::query()
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '>', now())
            ->count();

        $mrr = (float) DB::table('imobiliarias')
            ->join('planos', 'imobiliarias.plano_id', '=', 'planos.id')
            ->join('subscriptions', function ($join) {
                $join->on('subscriptions.imobiliaria_id', '=', 'imobiliarias.id')
                    ->whereIn('subscriptions.stripe_status', ['active', 'trialing']);
            })
            ->sum('planos.preco_mensal');

        return [
            'imobiliarias_total' => $imobiliariasTotal,
            'imobiliarias_ativas' => $imobiliariasAtivas,
            'imobiliarias_inativas' => $imobiliariasTotal - $imobiliariasAtivas,
            'assinaturas_ativas' => $assinaturasAtivas,
            'em_trial' => $emTrial,
            'mrr' => $mrr,
            'imoveis_total' => Imovel::withoutGlobalScopes()->count(),
            'usuarios_total' => User::query()->whereNotNull('imobiliaria_id')->count(),
            'planos_ativos' => Plano::query()->where('ativo', true)->count(),
        ];
    }

    /**
     * @return Collection<int, Imobiliaria>
     */
    public function recentImobiliarias(int $limit = 5): Collection
    {
        return Imobiliaria::query()
            ->with('plano')
            ->withCount([
                'usuarios',
                'imoveis' => fn ($query) => $query->withoutGlobalScopes(),
            ])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, array{plano: string, total: int, receita: float}>
     */
    public function distribuicaoPlanos(): Collection
    {
        return DB::table('planos')
            ->leftJoin('imobiliarias', 'planos.id', '=', 'imobiliarias.plano_id')
            ->where('planos.ativo', true)
            ->groupBy('planos.id', 'planos.nome', 'planos.preco_mensal')
            ->orderBy('planos.ordem')
            ->select([
                'planos.nome as plano',
                DB::raw('COUNT(imobiliarias.id) as total'),
                DB::raw('COUNT(imobiliarias.id) * planos.preco_mensal as receita'),
            ])
            ->get();
    }

    /**
     * @return list<array{etapa: string, total: int}>
     */
    public function activationFunnel(): array
    {
        $total = Imobiliaria::query()->count();

        $comImovel = Imobiliaria::query()
            ->whereHas('imoveis', fn ($q) => $q->withoutGlobalScopes())
            ->count();

        $comLead = Imobiliaria::query()
            ->whereHas('leads')
            ->count();

        $assinantes = (int) DB::table('subscriptions')
            ->whereIn('stripe_status', ['active', 'trialing'])
            ->distinct()
            ->count('imobiliaria_id');

        return [
            ['etapa' => 'Cadastro', 'total' => $total],
            ['etapa' => 'Primeiro imóvel', 'total' => $comImovel],
            ['etapa' => 'Primeiro lead', 'total' => $comLead],
            ['etapa' => 'Assinatura ativa', 'total' => $assinantes],
        ];
    }
}
