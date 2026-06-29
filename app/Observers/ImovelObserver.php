<?php

namespace App\Observers;

use App\Jobs\GeocodeImovelJob;
use App\Jobs\SyncImovelPortalsJob;
use App\Models\Imovel;
use App\Support\DashboardCache;

class ImovelObserver
{
    public function saved(Imovel $imovel): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $imovel->imobiliaria_id);

        if (! $imovel->latitude || ! $imovel->longitude) {
            GeocodeImovelJob::dispatch($imovel->id);
        }

        if ($imovel->publicado_em && $imovel->wasChanged(['publicado_em', 'titulo', 'valor', 'status'])) {
            SyncImovelPortalsJob::dispatch($imovel->id);
        }
    }

    public function deleted(Imovel $imovel): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $imovel->imobiliaria_id);
    }
}
