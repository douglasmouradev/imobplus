<?php

namespace Tests\Feature;

use App\Models\Imovel;
use App\Models\User;
use App\Support\CustomDomainVerifier;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class SprintFeaturesTest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_portal_feed_xml_is_public(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Casa Feed',
            'slug' => 'casa-feed',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'cidade' => 'SP',
            'bairro' => 'Centro',
            'endereco' => [],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.feed', $imobiliaria->subdominio))
            ->assertOk()
            ->assertSee('Casa Feed');
    }

    public function test_relatorios_and_atividade_pages(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        \App\Services\TenantContext::set($imobiliaria);

        $this->actingAs($dono)->get(route('painel.relatorios.index'))->assertOk();
        $this->actingAs($dono)->get(route('painel.atividade.index'))->assertOk();
        $this->actingAs($dono)->get(route('painel.importacao.index'))->assertOk();
    }

    public function test_export_leads_csv(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        \App\Services\TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.relatorios.export.leads'))
            ->assertOk();
    }

    public function test_api_can_create_imovel_with_write_token(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono([
            'recursos' => ['site_publico', 'crm_completo', 'api'],
        ]);

        \App\Services\TenantContext::set($imobiliaria);

        $token = $dono->createToken('test', ['api:read', 'api:write'])->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/v1/imoveis', [
                'titulo' => 'Apartamento API',
                'tipo' => 'apartamento',
                'finalidade' => 'venda',
                'valor' => 450000,
                'cidade' => 'São Paulo',
                'bairro' => 'Centro',
            ])
            ->assertCreated()
            ->assertJsonPath('data.titulo', 'Apartamento API');
    }

    public function test_welcome_notification_on_signup(): void
    {
        Notification::fake();

        $this->post(route('onboarding.signup.store'), [
            'nome_imobiliaria' => 'Beta Imóveis',
            'subdominio' => 'beta-imoveis',
            'nome' => 'João',
            'email' => 'joao@beta.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'accept_terms' => '1',
        ])->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'joao@beta.local')->first();
        Notification::assertSentTo($user, \App\Notifications\WelcomeNotification::class);
    }

    public function test_custom_domain_verifier_returns_bool(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();
        $imobiliaria->update(['dominio_custom' => 'invalid.example.test']);

        $this->assertIsBool(CustomDomainVerifier::verify($imobiliaria));
    }

    public function test_lead_polling_endpoint(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        \App\Services\TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->getJson(route('painel.leads.polling'))
            ->assertOk()
            ->assertJsonStructure(['novos_leads', 'server_time']);
    }
}
