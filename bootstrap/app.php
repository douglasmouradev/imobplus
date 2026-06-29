<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'stripe/*',
        ]);

        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            if ($user?->isSuperAdmin()) {
                return route('admin.dashboard');
            }

            if ($user?->imobiliaria_id) {
                return route('painel.dashboard');
            }

            return route('home');
        });

        $middleware->web(append: [
            \App\Http\Middleware\IdentifyImobiliaria::class,
            \App\Http\Middleware\SecureHeaders::class,
        ]);

        $middleware->api(prepend: [
            \App\Http\Middleware\IdentifyImobiliaria::class,
        ]);

        $middleware->append(\App\Http\Middleware\ClearTenantContext::class);

        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '*'));

        $middleware->priority([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\IdentifyImobiliaria::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->alias([
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'tenant' => \App\Http\Middleware\EnsureTenantUser::class,
            'subscribed' => \App\Http\Middleware\EnsureSubscribed::class,
            'impersonating' => \App\Http\Middleware\EnsureImpersonating::class,
            'tenant.public' => \App\Http\Middleware\ResolvePublicTenant::class,
            'plan.feature' => \App\Http\Middleware\EnsurePlanFeature::class,
            'super_admin.2fa' => \App\Http\Middleware\EnsureSuperAdminTwoFactor::class,
            'tenant.2fa' => \App\Http\Middleware\EnsureTenantTwoFactor::class,
            'api.ip' => \App\Http\Middleware\EnsureApiIpAllowlist::class,
            'ability' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
            'abilities' => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
