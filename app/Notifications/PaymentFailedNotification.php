<?php

namespace App\Notifications;

use App\Models\Imobiliaria;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Imobiliaria $imobiliaria,
        public ?string $invoiceId = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Falha no pagamento — '.config('imobplus.name'))
            ->line('Não foi possível processar o pagamento da assinatura de '.$this->imobiliaria->nome.'.')
            ->line('Atualize seu método de pagamento para evitar interrupção do serviço.')
            ->action('Gerenciar assinatura', route('billing.portal'));
    }
}
