<?php

namespace App\Console\Commands;

use App\Models\Imobiliaria;
use App\Support\CustomDomainVerifier;
use App\Support\TenantResolver;
use Illuminate\Console\Command;

class VerifyCustomDomains extends Command
{
    protected $signature = 'imob:verify-domains';

    protected $description = 'Verifica DNS dos domínios customizados dos tenants';

    public function handle(): int
    {
        $verified = 0;

        Imobiliaria::query()
            ->whereNotNull('dominio_custom')
            ->each(function (Imobiliaria $imobiliaria) use (&$verified) {
                if (CustomDomainVerifier::verify($imobiliaria)) {
                    $imobiliaria->update(['dominio_custom_verified_at' => now()]);
                    TenantResolver::forget($imobiliaria);
                    $verified++;
                    $this->line("OK: {$imobiliaria->dominio_custom}");
                } else {
                    if ($imobiliaria->dominio_custom_verified_at) {
                        $imobiliaria->update(['dominio_custom_verified_at' => null]);
                        TenantResolver::forget($imobiliaria);
                    }
                    $this->warn("Pendente: {$imobiliaria->dominio_custom}");
                }
            });

        $this->info("Domínios verificados: {$verified}");

        return self::SUCCESS;
    }
}
