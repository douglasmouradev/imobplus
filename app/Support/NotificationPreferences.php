<?php

namespace App\Support;

use App\Models\User;

class NotificationPreferences
{
    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'novo_lead' => 'Novo lead recebido',
            'stale_lead' => 'Lead sem contato (SLA)',
            'visita_reminder' => 'Lembrete de visita',
            'weekly_summary' => 'Resumo semanal',
            'trial_reminder' => 'Trial expirando',
            'payment_failed' => 'Falha de pagamento',
            'backup_failed' => 'Falha de backup (admin)',
        ];
    }

    public static function wants(?User $user, string $key): bool
    {
        if (! $user) {
            return true;
        }

        $prefs = $user->preferencias_notificacao ?? [];

        return (bool) ($prefs[$key] ?? true);
    }

    /**
     * @param  array<string, bool>  $input
     */
    public static function merge(User $user, array $input): array
    {
        $merged = [];

        foreach (array_keys(self::labels()) as $key) {
            $merged[$key] = (bool) ($input[$key] ?? false);
        }

        return $merged;
    }
}
