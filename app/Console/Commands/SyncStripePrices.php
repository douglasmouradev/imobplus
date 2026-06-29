<?php

namespace App\Console\Commands;

use App\Models\Plano;
use Illuminate\Console\Command;

class SyncStripePrices extends Command
{
    protected $signature = 'imob:sync-stripe-prices';

    protected $description = 'Sincroniza stripe_price_id dos planos a partir das variáveis STRIPE_PRICE_* no .env';

    /**
     * @var array<string, string>
     */
    private array $map = [
        'starter' => 'imobplus.stripe_prices.starter',
        'profissional' => 'imobplus.stripe_prices.profissional',
        'enterprise' => 'imobplus.stripe_prices.enterprise',
    ];

    public function handle(): int
    {
        $updated = 0;

        foreach ($this->map as $slug => $configKey) {
            $plano = Plano::query()->where('slug', $slug)->first();

            if (! $plano) {
                $this->warn("Plano \"{$slug}\" não encontrado. Execute: php artisan db:seed --class=PlanoSeeder");

                continue;
            }

            $priceId = config($configKey);

            if (! filled($priceId)) {
                $envKey = 'STRIPE_PRICE_'.strtoupper($slug === 'profissional' ? 'PROFISSIONAL' : strtoupper($slug));
                $this->line("<comment>{$envKey}</comment> vazio — {$plano->nome} permanece sem price ID.");

                continue;
            }

            $plano->update(['stripe_price_id' => $priceId]);
            $this->info("{$plano->nome}: {$priceId}");
            $updated++;
        }

        if ($updated === 0) {
            $this->newLine();
            $this->comment('Nenhum price ID aplicado. Configure no .env:');
            $this->line('  STRIPE_PRICE_STARTER=price_...');
            $this->line('  STRIPE_PRICE_PROFISSIONAL=price_...');
            $this->line('  STRIPE_PRICE_ENTERPRISE=price_...');
            $this->newLine();
            $this->comment('Crie os preços em: https://dashboard.stripe.com/test/products');

            return self::FAILURE;
        }

        $this->newLine();
        $this->info("{$updated} plano(s) atualizado(s).");

        return self::SUCCESS;
    }
}
