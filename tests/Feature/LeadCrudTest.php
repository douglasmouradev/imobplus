<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\User;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_dono_can_create_lead(): void
    {
        [$imobiliaria, $dono] = $this->tenant();

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)->post(route('painel.leads.store'), [
            'nome' => 'Lead Teste',
            'origem' => 'site',
            'estagio' => 'novo',
            'email' => 'lead@test.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', ['nome' => 'Lead Teste', 'imobiliaria_id' => $imobiliaria->id]);
    }

    public function test_corretor_can_view_kanban(): void
    {
        [$imobiliaria, , $corretor] = $this->tenantComCorretor();

        TenantContext::set($imobiliaria);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Lead Kanban',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($corretor)
            ->get(route('painel.leads.index'))
            ->assertOk()
            ->assertSee('Lead Kanban');
    }

    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    private function tenant(): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 10, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id, 'nome' => 'Test', 'slug' => 'test', 'subdominio' => 'test',
            'email' => 't@t.local', 'ativo' => true, 'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $dono->assignRole('dono');

        return [$imobiliaria, $dono];
    }

    /**
     * @return array{0: Imobiliaria, 1: User, 2: User}
     */
    private function tenantComCorretor(): array
    {
        [$imobiliaria, $dono] = $this->tenant();
        $corretor = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $corretor->assignRole('corretor');

        return [$imobiliaria, $dono, $corretor];
    }
}
