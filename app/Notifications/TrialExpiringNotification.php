<?php

namespace App\Notifications;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrialExpiringNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Imobiliaria $imobiliaria, private int $daysLeft) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Seu trial expira em '.$this->daysLeft.' dia(s)')
            ->greeting('Olá, '.$notifiable->name)
            ->line('O período de teste da **'.$this->imobiliaria->nome.'** termina em **'.$this->daysLeft.' dia(s)**.')
            ->action('Escolher um plano', route('billing.index'))
            ->line('Assine agora para manter o painel e o site público ativos.');
    }
}
