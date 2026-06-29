<?php

namespace App\Console\Commands;

use App\Enums\LeadEstagio;
use App\Models\Lead;
use App\Services\Automation\LeadAutomationEngine;
use Illuminate\Console\Command;

class RunLeadAutomationsCommand extends Command
{
    protected $signature = 'imob:run-lead-automations';

    protected $description = 'Executa regras de automação para leads parados';

    public function handle(LeadAutomationEngine $engine): int
    {
        $hours = (int) config('imobplus.lead_sla_hours', 24);
        $count = 0;

        Lead::withoutGlobalScopes()
            ->whereNotIn('estagio', [LeadEstagio::Fechado->value, LeadEstagio::Perdido->value])
            ->where('updated_at', '<', now()->subHours($hours))
            ->chunkById(100, function ($leads) use ($engine, &$count) {
                foreach ($leads as $lead) {
                    $engine->onLeadStale($lead);
                    $count++;
                }
            });

        $this->info("{$count} leads processados.");

        return self::SUCCESS;
    }
}
