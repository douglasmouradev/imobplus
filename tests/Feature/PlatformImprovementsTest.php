<?php

namespace Tests\Feature;

use App\Models\Imovel;
use App\Models\Lead;
use App\Models\LeadAutomationRule;
use App\Models\User;
use App\Services\Automation\LeadAutomationEngine;
use App\Services\Geocoding\GeocodingService;
use App\Services\Portals\PortalSyncService;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class PlatformImprovementsTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_geocoding_from_brasil_api(): void
    {
        Http::fake([
            'brasilapi.com.br/*' => Http::response([
                'location' => ['coordinates' => [-46.6333, -23.5505]],
            ]),
        ]);

        $service = app(GeocodingService::class);
        $result = $service->geocode(['cep' => '01310100'], 'São Paulo', 'Bela Vista');

        $this->assertNotNull($result);
        $this->assertEqualsWithDelta(-23.5505, $result['latitude'], 0.001);
    }

    public function test_portal_sync_creates_records(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Apto Teste',
            'slug' => 'apto-teste',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'cidade' => 'São Paulo',
            'bairro' => 'Centro',
            'endereco' => ['cidade' => 'São Paulo', 'uf' => 'SP'],
            'publicado_em' => now(),
        ]);

        $sync = app(PortalSyncService::class);
        $results = $sync->syncImovel($imovel);

        $this->assertNotEmpty($results);
        $this->assertDatabaseHas('imovel_portal_syncs', [
            'imovel_id' => $imovel->id,
            'portal' => 'zap',
            'status' => 'synced',
        ]);
    }

    public function test_lead_automation_assigns_corretor(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $corretor = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $corretor->assignRole('corretor');

        LeadAutomationRule::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Teste RR',
            'trigger_event' => 'lead_created',
            'action' => 'assign_round_robin',
            'ativo' => true,
        ]);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Maria',
            'email' => 'maria@test.local',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->assertEquals($corretor->id, $lead->fresh()->corretor_id);
    }

    public function test_automacao_page_loads(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.automacao.index'))
            ->assertOk()
            ->assertSee('Automação de leads');
    }

    public function test_portal_sync_route(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->post(route('painel.portais.sync'))
            ->assertRedirect()
            ->assertSessionHas('status');
    }

    public function test_painel_pwa_manifest(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.manifest'))
            ->assertOk()
            ->assertJsonPath('display', 'standalone');
    }

    public function test_relatorios_show_sales_funnel(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.relatorios.index'))
            ->assertOk()
            ->assertSee('Funil de vendas');
    }
}
