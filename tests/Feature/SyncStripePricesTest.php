<?php

namespace Tests\Feature;

use App\Models\Plano;
use Database\Seeders\PlanoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SyncStripePricesTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_updates_planos_from_config(): void
    {
        $this->seed(PlanoSeeder::class);

        Config::set('imobplus.stripe_prices.starter', 'price_test_starter');
        Config::set('imobplus.stripe_prices.profissional', 'price_test_pro');

        $this->artisan('imob:sync-stripe-prices')
            ->assertSuccessful();

        $this->assertSame('price_test_starter', Plano::query()->where('slug', 'starter')->value('stripe_price_id'));
        $this->assertSame('price_test_pro', Plano::query()->where('slug', 'profissional')->value('stripe_price_id'));
    }
}
