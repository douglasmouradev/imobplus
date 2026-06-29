<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible(): void
    {
        $this->get(route('home'))->assertOk();
    }

    public function test_guest_can_open_login_page(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_guest_can_open_signup_page(): void
    {
        $this->get(route('onboarding.signup'))->assertOk();
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_dashboard(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_super_admin_can_access_admin_panel(): void
    {
        $admin = $this->makeSuperAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_super_admin_without_2fa_cannot_access_admin_panel(): void
    {
        $admin = $this->makeSuperAdmin(withTwoFactor: false);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('painel.perfil.2fa'));
    }

    private function makeSuperAdmin(bool $withTwoFactor = true): User
    {
        $admin = User::factory()->create([
            'imobiliaria_id' => null,
            'email_verified_at' => now(),
        ]);

        $admin->forceFill([
            'is_super_admin' => true,
            'two_factor_secret' => $withTwoFactor ? encrypt('secret') : null,
            'two_factor_confirmed_at' => $withTwoFactor ? now() : null,
        ])->save();

        return $admin->fresh();
    }
}
