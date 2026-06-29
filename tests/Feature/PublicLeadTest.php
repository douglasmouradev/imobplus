<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\User;
use App\Notifications\NovoLeadRecebido;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PublicLeadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_contact_form_creates_lead_and_notifies_team(): void
    {
        Notification::fake();

        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'a@a.local',
            'ativo' => true,
        ]);

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        $this->post(route('site.contato.store', 'alpha-imoveis'), [
            'nome' => 'Maria Silva',
            'email' => 'maria@example.com',
            'telefone' => '11999999999',
            'mensagem' => 'Tenho interesse',
            'consentimento' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Maria Silva',
            'email' => 'maria@example.com',
            'consentimento_versao' => config('imobplus.legal_version'),
        ]);

        Notification::assertSentTo($dono, NovoLeadRecebido::class);
    }

    public function test_honeypot_skips_lead_creation(): void
    {
        Notification::fake();

        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'a@a.local',
            'ativo' => true,
        ]);

        $this->post(route('site.contato.store', 'alpha-imoveis'), [
            'nome' => 'Bot',
            'email' => 'bot@spam.com',
            'website' => 'http://spam.test',
        ])->assertRedirect();

        $this->assertDatabaseCount('leads', 0);
        Notification::assertNothingSent();
    }
}
