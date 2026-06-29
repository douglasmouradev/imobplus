<?php

namespace App\Actions\Leads;

use App\Models\Lead;
use App\Models\User;
use App\Notifications\NovoLeadRecebido;
use App\Services\Push\PushNotificationService;
use App\Support\WebhookDispatcher;
use Illuminate\Support\Facades\Notification;

class NotifyNovoLead
{
    public function __construct(private PushNotificationService $push) {}

    public function execute(Lead $lead): void
    {
        $destinatarios = User::query()
            ->where('imobiliaria_id', $lead->imobiliaria_id)
            ->where(function ($query) use ($lead) {
                $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente']));

                if ($lead->corretor_id) {
                    $query->orWhere('id', $lead->corretor_id);
                }
            })
            ->get()
            ->unique('id')
            ->filter(fn (User $user) => \App\Support\NotificationPreferences::wants($user, 'novo_lead'));

        if ($destinatarios->isNotEmpty()) {
            Notification::send($destinatarios, new NovoLeadRecebido($lead));
        }

        WebhookDispatcher::dispatch($lead->imobiliaria_id, 'lead.created', [
            'id' => $lead->id,
            'nome' => $lead->nome,
            'email' => $lead->email,
            'telefone' => $lead->telefone,
            'origem' => $lead->origem->value,
            'estagio' => $lead->estagio->value,
            'imovel_id' => $lead->imovel_id,
            'created_at' => $lead->created_at?->toIso8601String(),
        ]);

        $this->push->notifyNewLead($lead);
    }
}
