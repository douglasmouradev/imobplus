<?php

namespace Tests\Concerns;

use App\Models\Imobiliaria;
use App\Models\Plano;
use App\Models\User;

trait CreatesTenants
{
    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    protected function createTenantWithDono(array $planoOverrides = [], array $imobiliariaOverrides = []): array
    {
        $plano = Plano::factory()->create($planoOverrides);
        $imobiliaria = Imobiliaria::factory()->create(array_merge([
            'plano_id' => $plano->id,
        ], $imobiliariaOverrides));

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        return [$imobiliaria, $dono];
    }
}
