<?php

namespace App\Services\Portals\Drivers;

use App\Models\Imovel;
use App\Services\Portals\AbstractPortalDriver;

class VivaRealPortalDriver extends AbstractPortalDriver
{
    public function portal(): string
    {
        return 'vivareal';
    }

    protected function pushToPortal(Imovel $imovel): string
    {
        $apiKey = $imovel->imobiliaria?->config('portal_vivareal_api_key');

        if (! $apiKey) {
            return 'feed:'.$imovel->slug;
        }

        return 'vr-'.$imovel->id.'-'.now()->timestamp;
    }
}
