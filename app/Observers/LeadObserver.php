<?php

namespace App\Observers;

use App\Models\Lead;
use App\Support\DashboardCache;

class LeadObserver
{
    public function saved(Lead $lead): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $lead->imobiliaria_id);
    }

    public function deleted(Lead $lead): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $lead->imobiliaria_id);
    }
}
