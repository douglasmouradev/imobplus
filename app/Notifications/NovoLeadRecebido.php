<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NovoLeadRecebido extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $lead = $this->lead->loadMissing(['imovel']);

        return (new MailMessage)
            ->subject('Novo lead: '.$lead->nome)
            ->greeting('Novo lead recebido')
            ->line('Um novo lead entrou no pipeline da sua imobiliária.')
            ->line('**Nome:** '.$lead->nome)
            ->line('**Contato:** '.($lead->email ?? $lead->telefone ?? '—'))
            ->when($lead->imovel, fn (MailMessage $mail) => $mail->line('**Imóvel:** '.$lead->imovel->titulo))
            ->line('**Origem:** '.$lead->origem->label())
            ->action('Ver lead', route('painel.leads.show', $lead));
    }
}
