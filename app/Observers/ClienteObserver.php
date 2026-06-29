<?php

namespace App\Observers;

use App\Models\Cliente;
use App\Support\DashboardCache;

class ClienteObserver
{
    public function saved(Cliente $cliente): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $cliente->imobiliaria_id);
    }

    public function deleted(Cliente $cliente): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $cliente->imobiliaria_id);
    }
}
