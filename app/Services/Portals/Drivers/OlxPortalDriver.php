<?php

namespace App\Services\Portals\Drivers;

use App\Models\Imovel;
use App\Services\Portals\AbstractPortalDriver;

class OlxPortalDriver extends AbstractPortalDriver
{
    public function portal(): string
    {
        return 'olx';
    }

    protected function pushToPortal(Imovel $imovel): string
    {
        $apiKey = $imovel->imobiliaria?->config('portal_olx_api_key');

        if (! $apiKey) {
            return 'feed:'.$imovel->slug;
        }

        return 'olx-'.$imovel->id.'-'.now()->timestamp;
    }
}
