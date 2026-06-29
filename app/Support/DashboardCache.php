<?php

namespace App\Support;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardCache
{
    public static function forgetForImobiliaria(?Imobiliaria $imobiliaria = null, ?int $imobiliariaId = null): void
    {
        $id = $imobiliaria?->id ?? $imobiliariaId;

        if (! $id) {
            return;
        }

        User::query()
            ->where('imobiliaria_id', $id)
            ->pluck('id')
            ->each(fn (int $userId) => Cache::forget(self::key($id, $userId)));
    }

    public static function forgetForUser(?User $user): void
    {
        if (! $user?->imobiliaria_id) {
            return;
        }

        Cache::forget(self::key($user->imobiliaria_id, $user->id));
    }

    public static function key(int $imobiliariaId, int $userId): string
    {
        return 'dashboard.v2.'.$imobiliariaId.'.'.$userId;
    }
}
