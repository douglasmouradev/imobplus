<?php

namespace Tests\Feature;

use App\Models\Imobiliaria;
use App\Models\Plano;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_cannot_mass_assign_super_admin_flag(): void
    {
        $user = User::factory()->create(['imobiliaria_id' => null]);

        $user->update(['is_super_admin' => true]);

        $this->assertFalse($user->fresh()->is_super_admin);
    }

    public function test_billing_success_does_not_change_plano_without_webhook(): void
    {
        $basico = Plano::query()->create([
            'nome' => 'Básico', 'slug' => 'basico', 'preco_mensal' => 99,
            'limite_imoveis' => 10, 'limite_usuarios' => 2, 'ativo' => true,
        ]);

        $profissional = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro', 'preco_mensal' => 349,
            'limite_imoveis' => 150, 'limite_usuarios' => 10, 'ativo' => true,
            'stripe_price_id' => 'price_test',
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $basico->id,
            'nome' => 'Alpha',
            'slug' => 'alpha',
            'subdominio' => 'alpha',
            'email' => 'a@a.local',
            'ativo' => true,
            'trial_ends_at' => now()->addDays(7),
        ]);

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        $this->actingAs($dono)
            ->get(route('billing.success', ['session_id' => 'cs_test_fake_session']))
            ->assertRedirect(route('painel.dashboard'));

        $this->assertSame($basico->id, $imobiliaria->fresh()->plano_id);
        $this->assertNotSame($profissional->id, $imobiliaria->fresh()->plano_id);
    }

    public function test_anonymize_lead_clears_consent_metadata(): void
    {
        [$imobiliaria, $dono] = $this->tenant();

        $lead = \App\Models\Lead::withoutGlobalScopes()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'nome' => 'Maria Silva',
            'email' => 'maria@test.local',
            'telefone' => '11999999999',
            'consentimento_at' => now(),
            'consentimento_ip' => '127.0.0.1',
            'consentimento_versao' => '2026-06',
            'estagio' => 'novo',
        ]);

        $this->actingAs($dono)
            ->post(route('painel.leads.anonymize', $lead))
            ->assertRedirect();

        $lead->refresh();

        $this->assertSame('Titular anonimizado #'.$lead->id, $lead->nome);
        $this->assertNull($lead->email);
        $this->assertNull($lead->consentimento_ip);
        $this->assertNull($lead->consentimento_at);
    }

    public function test_password_reset_is_scoped_to_tenant(): void
    {
        $sharedEmail = 'shared@example.com';

        [$imobiliariaA, $userA] = $this->tenantWithEmail($sharedEmail, 'alpha');
        [$imobiliariaB, $userB] = $this->tenantWithEmail($sharedEmail, 'beta');

        $token = \Illuminate\Support\Facades\Password::broker()->createToken($userA);

        $wrongStatus = \Illuminate\Support\Facades\Password::broker()->reset([
            'email' => $sharedEmail,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'token' => $token,
            'imobiliaria_id' => $imobiliariaB->id,
        ], fn () => null);

        $this->assertNotSame(\Illuminate\Support\Facades\Password::PASSWORD_RESET, $wrongStatus);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password', $userA->fresh()->password));

        $correctStatus = \Illuminate\Support\Facades\Password::broker()->reset([
            'email' => $sharedEmail,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'token' => $token,
            'imobiliaria_id' => $imobiliariaA->id,
        ], function ($user) {
            $user->forceFill(['password' => \Illuminate\Support\Facades\Hash::make('newpassword123')])->save();
        });

        $this->assertSame(\Illuminate\Support\Facades\Password::PASSWORD_RESET, $correctStatus);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $userA->fresh()->password));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('password', $userB->fresh()->password));
    }

    public function test_responses_include_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    private function tenantWithEmail(string $email, string $subdominio): array
    {
        $plano = Plano::query()->create([
            'nome' => 'Pro', 'slug' => 'pro-'.$subdominio, 'preco_mensal' => 100,
            'limite_imoveis' => 50, 'limite_usuarios' => 5, 'ativo' => true,
        ]);

        $imobiliaria = Imobiliaria::query()->create([
            'plano_id' => $plano->id,
            'nome' => ucfirst($subdominio),
            'slug' => $subdominio,
            'subdominio' => $subdominio,
            'email' => $email,
            'ativo' => true,
            'trial_ends_at' => now()->addDays(14),
        ]);

        $user = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email' => $email,
            'email_verified_at' => now(),
        ]);
        $user->assignRole('dono');

        return [$imobiliaria, $user];
    }

    /**
     * @return array{0: Imobiliaria, 1: User}
     */
    private function tenant(): array
    {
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
            'trial_ends_at' => now()->addDays(14),
        ]);

        $dono = User::factory()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'email_verified_at' => now(),
        ]);
        $dono->assignRole('dono');

        return [$imobiliaria, $dono];
    }
}
