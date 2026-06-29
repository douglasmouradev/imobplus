<?php

namespace Tests\Feature;

use App\Actions\Leads\SendLeadWhatsApp;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\PushSubscription;
use App\Models\User;
use App\Services\Portals\ZapPortalClient;
use App\Services\Push\PushNotificationService;
use App\Services\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class HighImpactFeaturesTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_send_lead_whatsapp_registers_interaction(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'João',
            'telefone' => '11999998888',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $result = app(SendLeadWhatsApp::class)->execute($lead, $dono, 'Olá João, tudo bem?');

        $this->assertSame('link', $result['mode']);
        $this->assertDatabaseHas('lead_interacoes', [
            'lead_id' => $lead->id,
            'tipo' => 'whatsapp',
        ]);
    }

    public function test_lead_whatsapp_endpoint(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Ana',
            'telefone' => '11988887777',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->postJson(route('painel.leads.whatsapp', $lead), ['mensagem' => 'Oi Ana!'])
            ->assertOk()
            ->assertJsonPath('ok', true);
    }

    public function test_zap_api_sync_posts_listing(): void
    {
        config(['imobplus.portals.zap_api_url' => 'https://api.zap.test/v1']);

        [$imobiliaria, $dono] = $this->createTenantWithDono();
        $imobiliaria->update([
            'configuracoes' => array_merge($imobiliaria->configuracoes ?? [], [
                'portal_zap_api_key' => 'sk-test',
            ]),
        ]);
        TenantContext::set($imobiliaria);

        Http::fake([
            'api.zap.test/*' => Http::response(['id' => 'zap-12345'], 201),
        ]);

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Casa ZAP',
            'slug' => 'casa-zap',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 800000,
            'cidade' => 'São Paulo',
            'bairro' => 'Moema',
            'endereco' => ['uf' => 'SP'],
            'publicado_em' => now(),
        ]);

        $result = app(ZapPortalClient::class)->publish($imovel);

        $this->assertSame('zap-12345', $result['external_id']);
        Http::assertSent(fn ($req) => str_contains($req->url(), '/listings'));
    }

    public function test_push_subscription_store(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->postJson(route('painel.push.subscribe'), [
                'endpoint' => 'https://push.example.com/sub/1',
                'keys' => ['p256dh' => 'key', 'auth' => 'auth'],
            ])
            ->assertOk();

        $this->assertDatabaseHas('push_subscriptions', [
            'user_id' => $dono->id,
            'endpoint' => 'https://push.example.com/sub/1',
        ]);
    }

    public function test_push_service_skips_without_vapid(): void
    {
        config(['imobplus.push.vapid_public' => null]);

        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $lead = Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Lead Push',
            'origem' => 'site',
            'estagio' => 'novo',
        ]);

        $this->assertSame(0, app(PushNotificationService::class)->notifyNewLead($lead));
    }

    public function test_whatsapp_webhook_creates_lead(): void
    {
        config(['imobplus.whatsapp.webhook_secret' => 'secret-test']);

        [$imobiliaria] = $this->createTenantWithDono();

        $this->postJson(route('webhooks.whatsapp.evolution', ['imobiliaria' => $imobiliaria->id]), [
            'event' => 'messages.upsert',
            'data' => [
                'key' => ['fromMe' => false, 'remoteJid' => '5511999887766@s.whatsapp.net'],
                'message' => ['conversation' => 'Quero visitar o apartamento'],
            ],
        ], ['X-Imob-Webhook-Secret' => 'secret-test'])
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertDatabaseHas('leads', [
            'imobiliaria_id' => $imobiliaria->id,
            'origem' => 'whatsapp',
        ]);
    }
}
