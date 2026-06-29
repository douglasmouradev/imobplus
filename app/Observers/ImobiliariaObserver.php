<?php

namespace App\Observers;

use App\Models\Imobiliaria;
use App\Support\TenantResolver;

class ImobiliariaObserver
{
    public function saved(Imobiliaria $imobiliaria): void
    {
        TenantResolver::forget($imobiliaria);
    }
}
