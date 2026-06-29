<?php

namespace App\Services\Portals;

use App\Models\Imovel;
use App\Models\ImovelPortalSync;

interface PortalDriver
{
    public function portal(): string;

    public function sync(Imovel $imovel): ImovelPortalSync;
}
