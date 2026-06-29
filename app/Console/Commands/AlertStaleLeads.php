<?php

namespace App\Console\Commands;

use App\Enums\LeadEstagio;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\StaleLeadNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class AlertStaleLeads extends Command
{
    protected $signature = 'imob:alert-stale-leads {--hours=24}';

    protected $description = 'Alerta sobre leads sem interação recente';

    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $cutoff = now()->subHours($hours);
        $sent = 0;

        Lead::query()
            ->whereNotIn('estagio', [LeadEstagio::Fechado, LeadEstagio::Perdido])
            ->where('updated_at', '<', $cutoff)
            ->whereDoesntHave('interacoes', fn ($q) => $q->where('realizada_em', '>=', $cutoff))
            ->with('corretor')
            ->each(function (Lead $lead) use ($hours, &$sent) {
                $recipients = User::query()
                    ->where('imobiliaria_id', $lead->imobiliaria_id)
                    ->where(function ($q) use ($lead) {
                        $q->whereHas('roles', fn ($r) => $r->whereIn('name', ['dono', 'gerente']));
                        if ($lead->corretor_id) {
                            $q->orWhere('id', $lead->corretor_id);
                        }
                    })
                    ->get()
                    ->unique('id')
                    ->filter(fn (User $u) => \App\Support\NotificationPreferences::wants($u, 'stale_lead'));

                Notification::send($recipients, new StaleLeadNotification($lead, $hours));
                $sent += $recipients->count();
            });

        $this->info("Alertas enviados: {$sent}");

        return self::SUCCESS;
    }
}
