<?php

namespace Tests\Feature;

use App\Models\Imovel;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\StripeWebhookEvent;
use App\Models\User;
use App\Services\Admin\PlatformMetrics;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Events\WebhookReceived;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class ScalabilityTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_health_endpoint_returns_status(): void
    {
        $this->get(route('health'))
            ->assertOk()
            ->assertJsonStructure(['status', 'checks', 'timestamp']);
    }

    public function test_platform_metrics_count_imoveis_without_tenant_context(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();

        TenantContext::set($imobiliaria);

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Métrica Teste',
            'slug' => 'metrica-teste',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 100000,
            'endereco' => ['cidade' => 'SP', 'uf' => 'SP'],
        ]);

        TenantContext::clear();

        $metrics = (new PlatformMetrics)->snapshot();

        $this->assertGreaterThanOrEqual(1, $metrics['imoveis_total']);
    }

    public function test_kanban_column_api_paginates_leads(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        for ($i = 0; $i < 25; $i++) {
            Lead::query()->create([
                'imobiliaria_id' => $imobiliaria->id,
                'corretor_id' => $dono->id,
                'nome' => 'Lead '.$i,
                'origem' => 'site',
                'estagio' => 'novo',
            ]);
        }

        $this->actingAs($dono)
            ->getJson(route('painel.leads.kanban.column', ['estagio' => 'novo', 'offset' => 20, 'limit' => 10]))
            ->assertOk()
            ->assertJsonPath('has_more', false)
            ->assertJsonCount(5, 'leads');
    }

    public function test_api_requires_enterprise_plan(): void
    {
        $plano = Plano::factory()->create([
            'recursos' => ['site_publico', 'crm_completo'],
        ]);
        [$imobiliaria, $dono] = $this->createTenantWithDono([], ['plano_id' => $plano->id]);

        TenantContext::set($imobiliaria);

        $token = $dono->createToken('test', ['api:read', 'api:write'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/imoveis')
            ->assertForbidden();
    }

    public function test_api_returns_imoveis_for_enterprise_plan(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        TenantContext::set($imobiliaria);

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'API Imóvel',
            'slug' => 'api-imovel',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 200000,
            'endereco' => ['cidade' => 'SP', 'uf' => 'SP'],
        ]);

        $token = $dono->createToken('test', ['api:read', 'api:write'])->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/imoveis')
            ->assertOk()
            ->assertJsonPath('data.0.titulo', 'API Imóvel');
    }

    public function test_stripe_webhook_is_idempotent(): void
    {
        $listener = app(\App\Listeners\SyncPlanoFromStripeWebhook::class);

        $payload = [
            'id' => 'evt_test_idempotent',
            'type' => 'customer.subscription.deleted',
            'data' => ['object' => ['customer' => 'cus_missing']],
        ];

        $listener->handle(new WebhookReceived($payload));
        $listener->handle(new WebhookReceived($payload));

        $this->assertSame(1, StripeWebhookEvent::query()->where('event_id', 'evt_test_idempotent')->count());
    }
}
