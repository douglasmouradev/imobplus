<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Visita;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VisitaReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Visita $visita) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $visita = $this->visita->load(['imovel', 'lead']);

        return (new MailMessage)
            ->subject('Lembrete: visita agendada')
            ->greeting('Olá, '.$notifiable->name)
            ->line('Visita **'.$visita->status->label().'** em **'.$visita->agendada_para?->format('d/m/Y H:i').'**')
            ->line('Imóvel: '.$visita->imovel?->titulo)
            ->line('Contato: '.($visita->lead?->nome ?? '—'))
            ->action('Ver visita', route('painel.visitas.show', $visita));
    }
}
