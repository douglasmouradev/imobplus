<?php

namespace App\Providers;

use App\Auth\Passwords\TenantAwarePasswordBrokerManager;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Listeners\SyncPlanoFromStripeWebhook;
use App\Models\Cliente;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Lead;
use App\Observers\ClienteObserver;
use App\Observers\ImobiliariaObserver;
use App\Observers\ImovelObserver;
use App\Observers\LeadObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Events\WebhookReceived;
use Laravel\Fortify\Http\Controllers\NewPasswordController as FortifyNewPasswordController;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('auth.password', fn ($manager, $app) => new TenantAwarePasswordBrokerManager($app));
        $this->app->bind(FortifyNewPasswordController::class, NewPasswordController::class);
    }

    public function boot(): void
    {
        Cashier::useCustomerModel(Imobiliaria::class);
        Cashier::calculateTaxes();

        Event::listen(WebhookReceived::class, SyncPlanoFromStripeWebhook::class);

        Imobiliaria::observe(ImobiliariaObserver::class);
        Lead::observe(LeadObserver::class);
        Imovel::observe(ImovelObserver::class);
        Cliente::observe(ClienteObserver::class);

        Paginator::defaultView('components.ui.pagination');
        Paginator::defaultSimpleView('components.ui.pagination');

        $this->assertProductionSecurity();
    }

    private function assertProductionSecurity(): void
    {
        if (! $this->app->isProduction()) {
            return;
        }

        if (config('app.debug')) {
            throw new \RuntimeException('APP_DEBUG deve estar desabilitado em produção.');
        }

        if (! config('session.encrypt')) {
            throw new \RuntimeException('SESSION_ENCRYPT deve ser true em produção.');
        }

        if (! config('session.secure')) {
            throw new \RuntimeException('SESSION_SECURE_COOKIE deve ser true em produção.');
        }

        if (! filled(config('imobplus.turnstile.secret_key'))) {
            throw new \RuntimeException('TURNSTILE_SECRET_KEY é obrigatório em produção.');
        }

        if (! filled(env('STRIPE_WEBHOOK_SECRET'))) {
            throw new \RuntimeException('STRIPE_WEBHOOK_SECRET é obrigatório em produção.');
        }

        if (! config('imobplus.enforce_subscription')) {
            Log::critical('IMOBPLUS_ENFORCE_SUBSCRIPTION está desabilitado em produção.');
        }
    }
}
