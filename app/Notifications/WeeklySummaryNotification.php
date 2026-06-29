<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WeeklySummaryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, int>  $metrics
     */
    public function __construct(private array $metrics) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Resumo semanal — '.config('imobplus.name'))
            ->greeting('Olá, '.$notifiable->name)
            ->line('Novos leads: **'.$this->metrics['leads_novos'].'**')
            ->line('Imóveis publicados: **'.$this->metrics['imoveis_publicados'].'**')
            ->line('Visitas realizadas: **'.$this->metrics['visitas_realizadas'].'**')
            ->line('Leads sem contato há 24h+: **'.$this->metrics['leads_parados'].'**')
            ->action('Abrir painel', route('painel.dashboard'));
    }
}
