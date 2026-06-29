<?php

namespace App\Services\Portals\Drivers;

use App\Models\Imovel;
use App\Services\Portals\AbstractPortalDriver;
use App\Services\Portals\ZapPortalClient;

class ZapPortalDriver extends AbstractPortalDriver
{
    public function __construct(private ZapPortalClient $client) {}

    public function portal(): string
    {
        return 'zap';
    }

    protected function pushToPortal(Imovel $imovel): string
    {
        $result = $this->client->publish($imovel);

        return $result['external_id'];
    }
}
