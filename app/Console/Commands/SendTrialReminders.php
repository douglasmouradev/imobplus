<?php

namespace App\Console\Commands;

use App\Models\Imobiliaria;
use App\Models\User;
use App\Notifications\TrialExpiringNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendTrialReminders extends Command
{
    protected $signature = 'imob:send-trial-reminders';

    protected $description = 'Envia lembretes de trial expirando (D-3 e D-1)';

    public function handle(): int
    {
        $sent = 0;

        foreach ([3, 1] as $days) {
            Imobiliaria::query()
                ->where('ativo', true)
                ->whereNull('stripe_id')
                ->whereDate('trial_ends_at', now()->addDays($days)->toDateString())
                ->each(function (Imobiliaria $imobiliaria) use ($days, &$sent) {
                    $owners = User::query()
                        ->where('imobiliaria_id', $imobiliaria->id)
                        ->whereHas('roles', fn ($q) => $q->where('name', 'dono'))
                        ->get()
                        ->filter(fn (User $u) => \App\Support\NotificationPreferences::wants($u, 'trial_reminder'));

                    Notification::send($owners, new TrialExpiringNotification($imobiliaria, $days));
                    $sent += $owners->count();
                });
        }

        $this->info("Lembretes enviados: {$sent}");

        return self::SUCCESS;
    }
}
