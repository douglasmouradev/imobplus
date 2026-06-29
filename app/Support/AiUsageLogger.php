<?php

namespace App\Support;

use App\Models\AiUsageLog;
use App\Models\User;

class AiUsageLogger
{
    public static function log(string $tipo, ?User $user = null, ?int $imobiliariaId = null, int $tokensEstimados = 0): void
    {
        AiUsageLog::query()->create([
            'imobiliaria_id' => $imobiliariaId ?? $user?->imobiliaria_id,
            'user_id' => $user?->id,
            'tipo' => $tipo,
            'tokens_estimados' => $tokensEstimados,
            'created_at' => now(),
        ]);
    }

    /**
     * @return array{hoje: int, mes: int}
     */
    public static function usageForTenant(int $imobiliariaId): array
    {
        return [
            'hoje' => AiUsageLog::query()
                ->where('imobiliaria_id', $imobiliariaId)
                ->whereDate('created_at', today())
                ->count(),
            'mes' => AiUsageLog::query()
                ->where('imobiliaria_id', $imobiliariaId)
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
        ];
    }
}
