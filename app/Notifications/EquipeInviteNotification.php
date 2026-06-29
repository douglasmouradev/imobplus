<?php

namespace App\Notifications;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EquipeInviteNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private string $temporaryPassword, private User $invitedBy) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Você foi convidado para o '.config('imobplus.name'))
            ->greeting('Olá, '.$notifiable->name)
            ->line($this->invitedBy->name.' adicionou você à equipe.')
            ->line('E-mail: **'.$notifiable->email.'**')
            ->line('Senha temporária: **'.$this->temporaryPassword.'**')
            ->action('Fazer login', route('login'))
            ->line('Altere sua senha após o primeiro acesso.');
    }
}
