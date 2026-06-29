<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Lead;
use App\Models\Plano;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LgpdTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_legal_pages_are_accessible(): void
    {
        $this->get(route('legal.termos'))->assertOk()->assertSee('Termos de Uso');
        $this->get(route('legal.privacidade'))->assertOk()->assertSee('Política de Privacidade');
        $this->get(route('legal.cookies'))->assertOk()->assertSee('Política de Cookies');
        $this->get(route('legal.titular'))->assertOk()->assertSee('Direitos do Titular');
    }

    public function test_signup_requires_terms_acceptance(): void
    {
        $this->post(route('onboarding.signup.store'), [
            'nome_imobiliaria' => 'Beta Imóveis',
            'subdominio' => 'beta-imoveis',
            'nome' => 'João',
            'email' => 'joao@beta.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('accept_terms');
    }

    public function test_signup_records_consent(): void
    {
        $this->post(route('onboarding.signup.store'), [
            'nome_imobiliaria' => 'Beta Imóveis',
            'subdominio' => 'beta-imoveis',
            'nome' => 'João',
            'email' => 'joao@beta.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'accept_terms' => '1',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', [
            'email' => 'joao@beta.local',
            'privacy_version' => config('imobplus.legal_version'),
            'email_verified_at' => null,
        ]);

        $this->assertDatabaseHas('imobiliarias', [
            'subdominio' => 'beta-imoveis',
            'privacy_version' => config('imobplus.legal_version'),
        ]);
    }

    public function test_user_can_export_personal_data(): void
    {
        $user = $this->createTenantUser();

        Lead::query()->create([
            'imobiliaria_id' => $user->imobiliaria_id,
            'nome' => 'Maria Export',
            'email' => 'maria-export@example.com',
            'origem' => 'formulario',
            'estagio' => 'novo',
        ]);

        $response = $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get(route('painel.privacidade.export'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/json; charset=utf-8')
            ->assertSee('joao@alpha.local')
            ->assertSee('Maria Export')
            ->assertSee('dados_operacionais');
    }

    public function test_dono_can_delete_organization_with_anonymization(): void
    {
        $imobiliaria = $this->createImobiliaria();
        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        $corretor = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $corretor->assignRole('corretor');

        $lead = Lead::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'corretor_id' => $corretor->id,
            'nome' => 'Lead Org',
            'email' => 'lead@example.com',
            'origem' => 'formulario',
            'estagio' => 'novo',
        ]);

        app(\App\Actions\Privacy\DeleteUserAccount::class)->execute($dono, true);

        $this->assertFalse($imobiliaria->fresh()->ativo);
        $this->assertNull(User::query()->find($dono->id));
        $this->assertNull(User::query()->find($corretor->id));
        $this->assertSame('Titular anonimizado #'.$lead->id, $lead->fresh()->nome);
        $this->assertNull($lead->fresh()->email);
    }

    public function test_delete_user_account_action_removes_user(): void
    {
        $imobiliaria = $this->createImobiliaria();
        $corretor = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $corretor->assignRole('corretor');

        app(\App\Actions\Privacy\DeleteUserAccount::class)->execute($corretor);

        $this->assertNull(User::query()->find($corretor->id));
    }

    public function test_lead_can_be_anonymized(): void
    {
        $user = $this->createTenantUser();

        $lead = Lead::query()->create([
            'imobiliaria_id' => $user->imobiliaria_id,
            'nome' => 'Maria Silva',
            'email' => 'maria@example.com',
            'telefone' => '11999999999',
            'origem' => 'formulario',
            'estagio' => 'novo',
        ]);

        $this->actingAs($user)
            ->post(route('painel.leads.anonymize', $lead))
            ->assertRedirect();

        $lead->refresh();
        $this->assertSame('Titular anonimizado #'.$lead->id, $lead->nome);
        $this->assertNull($lead->email);
        $this->assertNull($lead->telefone);
        $this->assertNull($lead->consentimento_ip);
    }

    private function createImobiliaria(): Imobiliaria
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        return Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => 'Alpha',
            'slug' => 'alpha',
            'subdominio' => 'alpha-imoveis',
            'email' => 'a@a.local',
            'ativo' => true,
            'trial_ends_at' => now()->addDays(14),
        ]);
    }

    private function createTenantUser(): User
    {
        $imobiliaria = $this->createImobiliaria();
        $user = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email' => 'joao@alpha.local',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('dono');

        return $user;
    }
}
