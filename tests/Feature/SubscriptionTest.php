<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Plano;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        config(['imobplus.enforce_subscription' => true]);
    }

    public function test_expired_trial_redirects_to_billing(): void
    {
        $plano = Plano::query()->create([
            'nome' => 'Profissional',
            'slug' => 'profissional',
            'preco_mensal' => 349,
            'limite_imoveis' => 150,
            'limite_usuarios' => 10,
            'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha Imóveis',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'contato@alpha.local',
            'ativo' => true,
            'trial_ends_at' => now()->subDay(),
        ]);

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        $this->actingAs($dono)
            ->get(route('painel.dashboard'))
            ->assertRedirect(route('billing.index'));
    }

    public function test_active_trial_allows_painel_access(): void
    {
        $plano = Plano::query()->create([
            'nome' => 'Profissional',
            'slug' => 'profissional',
            'preco_mensal' => 349,
            'limite_imoveis' => 150,
            'limite_usuarios' => 10,
            'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha Imóveis',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'contato@alpha.local',
            'ativo' => true,
            'trial_ends_at' => now()->addDays(7),
        ]);

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        $this->actingAs($dono)
            ->get(route('painel.dashboard'))
            ->assertOk();
    }
}
