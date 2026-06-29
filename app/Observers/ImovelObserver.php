<?php

namespace App\Observers;

use App\Models\Imovel;
use App\Support\DashboardCache;

class ImovelObserver
{
    public function saved(Imovel $imovel): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $imovel->imobiliaria_id);
    }

    public function deleted(Imovel $imovel): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $imovel->imobiliaria_id);
    }
}
