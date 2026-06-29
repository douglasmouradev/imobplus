<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use App\Models\WebhookEndpoint;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class EnterpriseFeaturesTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_two_factor_setup_page_shows_enable_action(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get(route('painel.perfil.2fa'))
            ->assertOk()
            ->assertSee('Gerar QR Code')
            ->assertSee('Google Authenticator');
    }

    public function test_super_admin_without_2fa_is_redirected_to_setup(): void
    {
        $admin = User::factory()->create([
            'imobiliaria_id' => null,
            'email_verified_at' => now(),
        ]);
        $admin->forceFill(['is_super_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('painel.perfil.2fa'));
    }

    public function test_dono_can_export_organization_data(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        TenantContext::set($imobiliaria);

        Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Lead B2B',
            'email' => 'b2b@example.com',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get(route('painel.privacidade.export-organizacao'))
            ->assertOk()
            ->assertHeader('content-type', 'application/json; charset=utf-8')
            ->assertSee('Lead B2B')
            ->assertSee($imobiliaria->subdominio);
    }

    public function test_corretor_cannot_export_organization_data(): void
    {
        [$imobiliaria] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        $corretor = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $corretor->assignRole('corretor');

        TenantContext::set($imobiliaria);

        $this->actingAs($corretor)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get(route('painel.privacidade.export-organizacao'))
            ->assertForbidden();
    }

    public function test_dono_can_manage_webhooks_ui(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.integracoes.webhooks.index'))
            ->assertOk()
            ->assertSee('Webhooks outbound');

        $this->actingAs($dono)
            ->post(route('painel.integracoes.webhooks.store'), [
                'url' => 'https://example.com/webhook',
                'events' => ['lead.created'],
            ])
            ->assertRedirect(route('painel.integracoes.webhooks.index'));

        $this->assertDatabaseHas('webhook_endpoints', [
            'imobiliaria_id' => $imobiliaria->id,
            'url' => 'https://example.com/webhook',
        ]);
    }

    public function test_api_can_create_lead_with_write_ability(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        TenantContext::set($imobiliaria);

        $token = $dono->createToken('integration', ['api:read', 'api:write'])->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/leads', [
                'nome' => 'Lead via API',
                'email' => 'api-lead@example.com',
                'origem' => 'site',
            ])
            ->assertCreated()
            ->assertJsonPath('data.nome', 'Lead via API');

        $this->assertDatabaseHas('leads', [
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Lead via API',
            'email' => 'api-lead@example.com',
        ]);
    }

    public function test_api_cannot_create_lead_without_write_ability(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        TenantContext::set($imobiliaria);

        $token = $dono->createToken('read-only', ['api:read'])->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/leads', [
                'nome' => 'Lead bloqueado',
                'email' => 'blocked@example.com',
            ])
            ->assertForbidden();
    }

    public function test_integracoes_hidden_without_api_plan(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo'],
        ]);

        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.integracoes.index'))
            ->assertRedirect(route('billing.index'));
    }

    public function test_webhook_belongs_to_tenant(): void
    {
        [$imobiliariaA, $donoA] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ], ['subdominio' => 'tenant-a']);
        [$imobiliariaB] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ], ['subdominio' => 'tenant-b']);

        TenantContext::set($imobiliariaA);

        $webhook = WebhookEndpoint::query()->create([
            'imobiliaria_id' => $imobiliariaB->id,
            'url' => 'https://other.example.com/hook',
            'secret' => 'secret',
            'events' => ['lead.created'],
            'ativo' => true,
        ]);

        $this->actingAs($donoA)
            ->get(route('painel.integracoes.webhooks.show', $webhook))
            ->assertNotFound();
    }
}
