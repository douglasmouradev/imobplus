<?php

namespace App\Support;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class LeadAssignment
{
    public static function nextCorretor(Imobiliaria $imobiliaria): ?int
    {
        if (! $imobiliaria->config('lead_round_robin', true)) {
            return null;
        }

        $corretores = User::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'corretor'))
            ->orderBy('id')
            ->pluck('id');

        if ($corretores->isEmpty()) {
            return null;
        }

        $key = "lead_round_robin:{$imobiliaria->id}";
        $index = (int) Cache::get($key, 0);
        $corretorId = $corretores[$index % $corretores->count()];
        Cache::put($key, $index + 1, now()->addDays(30));

        return $corretorId;
    }
}
