<?php

namespace App\Console\Commands;

use App\Enums\VisitaStatus;
use App\Models\User;
use App\Models\Visita;
use App\Notifications\VisitaReminderNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendVisitaReminders extends Command
{
    protected $signature = 'imob:send-visita-reminders';

    protected $description = 'Lembra corretores de visitas nas próximas 24h';

    public function handle(): int
    {
        $sent = 0;

        Visita::query()
            ->whereIn('status', [VisitaStatus::Pendente, VisitaStatus::Confirmada])
            ->whereBetween('agendada_para', [now(), now()->addDay()])
            ->with('corretor')
            ->each(function (Visita $visita) use (&$sent) {
                if ($visita->corretor && \App\Support\NotificationPreferences::wants($visita->corretor, 'visita_reminder')) {
                    Notification::send($visita->corretor, new VisitaReminderNotification($visita));
                    $sent++;
                }
            });

        $this->info("Lembretes de visita: {$sent}");

        return self::SUCCESS;
    }
}
