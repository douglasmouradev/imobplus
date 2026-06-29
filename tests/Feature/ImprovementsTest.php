<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Plano;
use App\Services\TenantContext;
use App\Support\DashboardCache;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class ImprovementsTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_home_shows_plan_prices(): void
    {
        Plano::factory()->create([
            'nome' => 'Pro',
            'slug' => 'pro-test',
            'preco_mensal' => 349,
            'ativo' => true,
            'ordem' => 1,
            'recursos' => ['site_publico', 'crm_completo'],
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('R$ 349')
            ->assertSee('canonical');
    }

    public function test_custom_404_page_renders(): void
    {
        $this->get('/rota-inexistente-xyz')
            ->assertNotFound()
            ->assertSee('Página não encontrada');
    }

    public function test_openapi_spec_is_available(): void
    {
        $this->get('/api/openapi.yaml')
            ->assertOk()
            ->assertHeader('content-type', 'application/yaml; charset=utf-8');
    }

    public function test_dashboard_cache_invalidates_when_lead_is_created(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $key = DashboardCache::key($imobiliaria->id, $dono->id);
        Cache::put($key, ['cached' => true], 60);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Novo Lead Cache',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->assertNull(Cache::get($key));
    }

    public function test_painel_search_returns_results(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Busca Especial XYZ',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->getJson(route('painel.search', ['q' => 'Especial']))
            ->assertOk()
            ->assertJsonPath('results.0.label', 'Busca Especial XYZ');
    }

    public function test_signup_accepts_plano_parameter(): void
    {
        $plano = Plano::factory()->create([
            'slug' => 'enterprise-test',
            'ativo' => true,
        ]);

        $this->get(route('onboarding.signup', ['plano' => $plano->slug]))
            ->assertOk()
            ->assertSee($plano->nome);
    }
}
