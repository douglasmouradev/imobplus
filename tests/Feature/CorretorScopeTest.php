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

class CorretorScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_corretor_only_sees_assigned_or_unassigned_leads(): void
    {
        [$imobiliaria, , $corretor, $outro] = $this->tenantComDoisCorretores();

        TenantContext::set($imobiliaria);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $corretor->id,
            'nome' => 'Lead do corretor',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $outro->id,
            'nome' => 'Lead de outro',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => null,
            'nome' => 'Lead sem corretor',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($corretor)
            ->get(route('painel.leads.index'))
            ->assertOk()
            ->assertSee('Lead do corretor')
            ->assertSee('Lead sem corretor')
            ->assertDontSee('Lead de outro');
    }

    public function test_corretor_cannot_view_other_corretor_lead(): void
    {
        [$imobiliaria, , $corretor, $outro] = $this->tenantComDoisCorretores();

        TenantContext::set($imobiliaria);

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $outro->id,
            'nome' => 'Lead privado',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($corretor)
            ->get(route('painel.leads.show', $lead))
            ->assertForbidden();
    }

    /**
     * @return array{0: Imobiliaria, 1: User, 2: User, 3: User}
     */
    private function tenantComDoisCorretores(): array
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

        $corretor = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $corretor->assignRole('corretor');

        $outro = User::factory()->create(['imobiliaria_id' => $imobiliaria->id, 'email_verified_at' => now()]);
        $outro->assignRole('corretor');

        return [$imobiliaria, $dono, $corretor, $outro];
    }
}
