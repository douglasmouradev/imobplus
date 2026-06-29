<?php

namespace Tests\Feature;

use App\Models\Imovel;
use App\Models\PortalFeedLog;
use App\Models\User;
use App\Models\Visita;
use App\Services\TenantContext;
use App\Support\NotificationPreferences;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

class SprintGHITest extends TestCase
{
    use CreatesTenants, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_portais_page_shows_feed_url(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono(['recursos' => ['site_publico', 'crm_completo', 'api']]);
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->get(route('painel.portais.index'))
            ->assertOk()
            ->assertSee('Feed XML');
    }

    public function test_notification_preferences_can_be_updated(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono();
        TenantContext::set($imobiliaria);

        $this->actingAs($dono)
            ->put(route('painel.perfil.notificacoes'), [
                'novo_lead' => '1',
                'stale_lead' => '0',
                'visita_reminder' => '1',
                'weekly_summary' => '0',
                'trial_reminder' => '1',
                'payment_failed' => '1',
                'backup_failed' => '0',
            ])
            ->assertRedirect();

        $dono->refresh();

        $this->assertFalse(NotificationPreferences::wants($dono, 'stale_lead'));
        $this->assertTrue(NotificationPreferences::wants($dono, 'novo_lead'));
    }

    public function test_map_data_returns_geolocated_imoveis(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Com mapa',
            'slug' => 'com-mapa',
            'tipo' => 'apartamento',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 300000,
            'cidade' => 'São Paulo',
            'bairro' => 'Centro',
            'endereco' => [],
            'latitude' => -23.5505,
            'longitude' => -46.6333,
            'publicado_em' => now(),
        ]);

        $this->get(route('site.map.data', $imobiliaria->subdominio))
            ->assertOk()
            ->assertJsonPath('imoveis.0.titulo', 'Com mapa');
    }

    public function test_service_worker_is_served(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();

        $this->get(route('site.sw', $imobiliaria->subdominio))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript');
    }

    public function test_visita_ics_export(): void
    {
        [$imobiliaria, $dono] = $this->createTenantWithDono(['recursos' => ['site_publico', 'crm_completo', 'agenda']]);
        TenantContext::set($imobiliaria);

        $imovel = Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Visita teste',
            'slug' => 'visita-teste',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 400000,
            'cidade' => 'SP',
            'bairro' => 'Centro',
            'endereco' => [],
        ]);

        $lead = \App\Models\Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Cliente',
            'email' => 'cliente@test.local',
            'origem' => 'site',
            'estagio' => 'novo',
            'imovel_id' => $imovel->id,
        ]);

        $visita = Visita::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'imovel_id' => $imovel->id,
            'lead_id' => $lead->id,
            'corretor_id' => $dono->id,
            'agendada_para' => now()->addDay(),
            'status' => 'pendente',
        ]);

        $this->actingAs($dono)
            ->get(route('painel.visitas.ics', $visita))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8');
    }

    public function test_feed_request_creates_portal_log(): void
    {
        [$imobiliaria] = $this->createTenantWithDono();

        Imovel::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'titulo' => 'Feed log',
            'slug' => 'feed-log',
            'tipo' => 'casa',
            'finalidade' => 'venda',
            'status' => 'disponivel',
            'valor' => 500000,
            'cidade' => 'SP',
            'bairro' => 'Centro',
            'endereco' => [],
            'publicado_em' => now(),
        ]);

        $this->get(route('site.feed', $imobiliaria->subdominio))->assertOk();

        $this->assertDatabaseHas('portal_feed_logs', [
            'imobiliaria_id' => $imobiliaria->id,
            'evento' => 'feed.request',
        ]);
    }

    public function test_admin_dashboard_shows_activation_funnel(): void
    {
        $admin = User::factory()->create([
            'imobiliaria_id' => null,
            'email_verified_at' => now(),
        ]);
        $admin->forceFill([
            'is_super_admin' => true,
            'two_factor_secret' => encrypt('secret'),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->actingAs($admin->fresh())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Funil de ativação');
    }

    public function test_prune_backups_command(): void
    {
        $this->artisan('imob:prune-backups')->assertSuccessful();
    }
}
