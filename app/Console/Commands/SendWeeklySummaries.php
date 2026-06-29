<?php

namespace App\Console\Commands;

use App\Enums\LeadEstagio;
use App\Enums\VisitaStatus;
use App\Models\Imobiliaria;
use App\Models\Imovel;
use App\Models\Lead;
use App\Models\User;
use App\Models\Visita;
use App\Notifications\WeeklySummaryNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendWeeklySummaries extends Command
{
    protected $signature = 'imob:send-weekly-summaries';

    protected $description = 'Envia resumo semanal para donos e gerentes';

    public function handle(): int
    {
        $sent = 0;
        $since = now()->subWeek();

        Imobiliaria::query()->where('ativo', true)->each(function (Imobiliaria $imobiliaria) use ($since, &$sent) {
            $metrics = [
                'leads_novos' => Lead::query()
                    ->where('imobiliaria_id', $imobiliaria->id)
                    ->where('created_at', '>=', $since)
                    ->count(),
                'imoveis_publicados' => Imovel::query()
                    ->where('imobiliaria_id', $imobiliaria->id)
                    ->where('created_at', '>=', $since)
                    ->whereNotNull('publicado_em')
                    ->count(),
                'visitas_realizadas' => Visita::query()
                    ->where('imobiliaria_id', $imobiliaria->id)
                    ->where('status', VisitaStatus::Realizada)
                    ->where('updated_at', '>=', $since)
                    ->count(),
                'leads_parados' => Lead::query()
                    ->where('imobiliaria_id', $imobiliaria->id)
                    ->whereNotIn('estagio', [LeadEstagio::Fechado, LeadEstagio::Perdido])
                    ->where('updated_at', '<', now()->subDay())
                    ->count(),
            ];

            $recipients = User::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente']))
                ->get()
                ->filter(fn (User $u) => \App\Support\NotificationPreferences::wants($u, 'weekly_summary'));

            Notification::send($recipients, new WeeklySummaryNotification($metrics));
            $sent += $recipients->count();
        });

        $this->info("Resumos enviados: {$sent}");

        return self::SUCCESS;
    }
}
