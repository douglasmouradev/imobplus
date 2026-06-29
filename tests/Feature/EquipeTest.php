<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dono_can_add_team_member_within_limit(): void
    {
        $plano = Plano::query()->create([
            'nome' => 'Starter', 'slug' => 'starter', 'preco_mensal' => 50,
            'limite_imoveis' => 10, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id, 'nome' => 'Test', 'slug' => 'test', 'subdominio' => 'test',
            'email' => 't@t.local', 'ativo' => true, 'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)->post(route('painel.equipe.store'), [
            'name' => 'Novo Corretor',
            'email' => 'novo@test.local',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'corretor',
        ])->assertRedirect(route('painel.equipe.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'novo@test.local',
            'imobiliaria_id' => $imobiliaria->id,
        ]);
    }

    public function test_cannot_add_member_when_limit_reached(): void
    {
        $plano = Plano::query()->create([
            'nome' => 'Mini', 'slug' => 'mini', 'preco_mensal' => 30,
            'limite_imoveis' => 5, 'limite_usuarios' => 1, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id, 'nome' => 'Solo', 'slug' => 'solo', 'subdominio' => 'solo',
            'email' => 's@s.local', 'ativo' => true, 'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.equipe.create'))
            ->assertForbidden();
    }
}
