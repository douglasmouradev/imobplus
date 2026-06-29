<?php

namespace App\Actions\Leads;

use App\Enums\LeadInteracaoTipo;
use App\Models\Lead;
use App\Models\LeadInteracao;
use App\Models\User;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Validation\ValidationException;

class SendLeadWhatsApp
{
    public function __construct(private WhatsAppService $whatsapp) {}

    /**
     * @return array{mode: string, sent: bool, url: ?string}
     */
    public function execute(Lead $lead, User $user, string $message): array
    {
        $message = trim($message);

        if ($message === '') {
            throw ValidationException::withMessages(['mensagem' => 'Informe a mensagem.']);
        }

        if (! $lead->telefone) {
            throw ValidationException::withMessages(['telefone' => 'Lead sem telefone cadastrado.']);
        }

        $imobiliaria = $lead->imobiliaria ?? $lead->imobiliaria()->first();

        if (! $imobiliaria) {
            throw ValidationException::withMessages(['lead' => 'Imobiliária não encontrada.']);
        }

        $sent = false;
        $mode = 'link';

        if ($this->whatsapp->isApiEnabled()) {
            $sent = $this->whatsapp->sendMessage($imobiliaria, $lead->telefone, $message);
            $mode = $sent ? 'api' : 'link';
        }

        LeadInteracao::query()->create([
            'lead_id' => $lead->id,
            'user_id' => $user->id,
            'tipo' => LeadInteracaoTipo::Whatsapp->value,
            'conteudo' => $message.($sent ? ' [enviado via API]' : ' [link WhatsApp]'),
            'realizada_em' => now(),
        ]);

        return [
            'mode' => $mode,
            'sent' => $sent,
            'url' => $this->whatsapp->buildUrl($imobiliaria, $lead->telefone, $message),
        ];
    }
}
