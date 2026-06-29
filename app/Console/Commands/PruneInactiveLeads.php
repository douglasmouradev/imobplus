<?php

namespace App\Console\Commands;

use App\Actions\Privacy\AnonymizeLead;
use App\Enums\LeadEstagio;
use App\Models\Lead;
use Illuminate\Console\Command;

class PruneInactiveLeads extends Command
{
    protected $signature = 'imob:prune-inactive-leads {--days=365} {--dry-run}';

    protected $description = 'Anonimiza leads perdidos inativos (LGPD)';

    public function handle(AnonymizeLead $anonymize): int
    {
        $days = (int) $this->option('days');
        $dryRun = (bool) $this->option('dry-run');

        $query = Lead::query()
            ->where('estagio', LeadEstagio::Perdido)
            ->where('updated_at', '<', now()->subDays($days))
            ->whereNotNull('email');

        $count = $query->count();

        if ($dryRun) {
            $this->info("Leads elegíveis: {$count}");

            return self::SUCCESS;
        }

        $query->each(fn (Lead $lead) => $anonymize->execute($lead));

        $this->info("Leads anonimizados: {$count}");

        return self::SUCCESS;
    }
}
