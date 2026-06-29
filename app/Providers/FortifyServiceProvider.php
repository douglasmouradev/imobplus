<?php

namespace App\Providers;

use App\Actions\Fortify\SendPasswordResetLink;
use App\Models\Imobiliaria;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\SendsPasswordResetLinks;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SendsPasswordResetLinks::class, SendPasswordResetLink::class);
    }

    public function boot(): void
    {
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.reset-password', ['request' => $request]));
        Fortify::confirmPasswordView(fn () => view('auth.confirm-password'));

        Fortify::redirects('login', function () {
            if (auth()->user()?->isSuperAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('painel.dashboard');
        });

        Fortify::authenticateUsing(function (Request $request) {
            $email = Str::lower($request->string('email')->toString());
            $password = $request->string('password')->toString();

            $user = null;

            if ($imobiliaria = TenantContext::get()) {
                $user = User::query()
                    ->where('email', $email)
                    ->where('imobiliaria_id', $imobiliaria->id)
                    ->first();
            } elseif ($request->filled('subdominio')) {
                $imobiliaria = Imobiliaria::query()
                    ->where('subdominio', Str::lower($request->string('subdominio')->toString()))
                    ->where('ativo', true)
                    ->first();

                if ($imobiliaria) {
                    $user = User::query()
                        ->where('email', $email)
                        ->where('imobiliaria_id', $imobiliaria->id)
                        ->first();

                    if ($user) {
                        TenantContext::set($imobiliaria);
                    }
                }
            } else {
                $user = User::query()
                    ->where('email', $email)
                    ->where('is_super_admin', true)
                    ->first();
            }

            if ($user && Hash::check($password, $user->password)) {
                if ($user->imobiliaria) {
                    TenantContext::set($user->imobiliaria);
                }

                return $user;
            }

            return null;
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('signup', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('public-site', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });

        RateLimiter::for('billing-checkout', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('privacy-export', function (Request $request) {
            return Limit::perHour(3)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('privacy-delete', function (Request $request) {
            return Limit::perHour(2)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api-token', function (Request $request) {
            return Limit::perHour(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('media-upload', function (Request $request) {
            return Limit::perMinute(20)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });
    }
}
