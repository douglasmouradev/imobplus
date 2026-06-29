<?php

namespace App\Console\Commands;

use App\Models\Imobiliaria;
use App\Services\Portals\PortalSyncService;
use Illuminate\Console\Command;

class SyncPortalsCommand extends Command
{
    protected $signature = 'imob:sync-portals {--imobiliaria= : ID da imobiliária}';

    protected $description = 'Sincroniza imóveis publicados com portais (ZAP, Viva Real, OLX)';

    public function handle(PortalSyncService $sync): int
    {
        if (! config('imobplus.portals.sync_enabled', true)) {
            $this->warn('Sincronização de portais desabilitada.');

            return self::SUCCESS;
        }

        $query = Imobiliaria::query()->where('ativo', true);

        if ($id = $this->option('imobiliaria')) {
            $query->where('id', $id);
        }

        $total = 0;

        foreach ($query->cursor() as $imobiliaria) {
            $count = $sync->syncImobiliaria($imobiliaria);
            $total += $count;
            $this->line("{$imobiliaria->nome}: {$count} imóveis processados");
        }

        $this->info("Total: {$total} imóveis sincronizados.");

        return self::SUCCESS;
    }
}
