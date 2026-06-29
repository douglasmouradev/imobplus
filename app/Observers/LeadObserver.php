<?php

namespace App\Observers;

use App\Models\Lead;
use App\Services\Automation\LeadAutomationEngine;
use App\Support\DashboardCache;

class LeadObserver
{
    public function created(Lead $lead): void
    {
        app(LeadAutomationEngine::class)->onLeadCreated($lead);
    }

    public function saved(Lead $lead): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $lead->imobiliaria_id);
    }

    public function deleted(Lead $lead): void
    {
        DashboardCache::forgetForImobiliaria(imobiliariaId: $lead->imobiliaria_id);
    }
}
