<?php

namespace App\Notifications;

use App\Models\Imobiliaria;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private Imobiliaria $imobiliaria) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Bem-vindo ao '.config('imobplus.name'))
            ->greeting('Olá, '.$notifiable->name.'!')
            ->line('Sua imobiliária **'.$this->imobiliaria->nome.'** foi criada com sucesso.')
            ->line('Seu site público: '.route('site.home', $this->imobiliaria->subdominio))
            ->action('Acessar o painel', route('painel.dashboard'))
            ->line('Comece cadastrando seu primeiro imóvel e convidando sua equipe.');
    }
}
