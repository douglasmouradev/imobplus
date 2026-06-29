<?php

namespace App\Jobs;

use App\Models\Imovel;
use App\Services\Portals\PortalSyncService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncImovelPortalsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $imovelId) {}

    public function handle(PortalSyncService $sync): void
    {
        $imovel = Imovel::withoutGlobalScopes()->find($this->imovelId);

        if (! $imovel?->publicado_em) {
            return;
        }

        $sync->syncImovel($imovel);
    }
}
