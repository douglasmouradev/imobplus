<?php

namespace App\Notifications;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StaleLeadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Lead $lead, private int $hours) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Lead sem contato há '.$this->hours.'h')
            ->greeting('Olá, '.$notifiable->name)
            ->line('O lead **'.$this->lead->nome.'** está sem interação há mais de '.$this->hours.' horas.')
            ->action('Ver lead', route('painel.leads.show', $this->lead))
            ->line('Entre em contato para não perder a oportunidade.');
    }
}
