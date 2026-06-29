<?php

namespace App\Services\Automation;

use App\Models\Lead;
use App\Models\LeadAutomationLog;
use App\Models\LeadAutomationRule;
use App\Models\User;
use App\Notifications\NovoLeadRecebido;
use App\Services\WhatsApp\WhatsAppService;
use App\Support\LeadAssignment;
use App\Support\NotificationPreferences;
use Illuminate\Support\Facades\Notification;

class LeadAutomationEngine
{
    public function __construct(private WhatsAppService $whatsapp) {}

    public function onLeadCreated(Lead $lead): void
    {
        $this->runRules($lead, 'lead_created');
    }

    public function onLeadStale(Lead $lead): void
    {
        $this->runRules($lead, 'lead_stale');
    }

    private function runRules(Lead $lead, string $event): void
    {
        $rules = LeadAutomationRule::query()
            ->where('imobiliaria_id', $lead->imobiliaria_id)
            ->where('ativo', true)
            ->where('trigger_event', $event)
            ->get();

        foreach ($rules as $rule) {
            if (! $this->matchesTrigger($lead, $rule)) {
                continue;
            }

            $this->executeAction($lead, $rule);
        }
    }

    private function matchesTrigger(Lead $lead, LeadAutomationRule $rule): bool
    {
        $config = $rule->trigger_config ?? [];

        if ($rule->trigger_event === 'lead_stale') {
            $hours = (int) ($config['hours'] ?? config('imobplus.lead_sla_hours', 24));

            return $lead->updated_at?->lt(now()->subHours($hours)) ?? false;
        }

        if ($rule->trigger_event === 'lead_created') {
            $origens = $config['origens'] ?? [];

            if ($origens === []) {
                return true;
            }

            return in_array($lead->origem->value, $origens, true);
        }

        return true;
    }

    private function executeAction(Lead $lead, LeadAutomationRule $rule): void
    {
        $config = $rule->action_config ?? [];

        match ($rule->action) {
            'notify_manager' => $this->notifyManagers($lead, $rule),
            'assign_round_robin' => $this->assignRoundRobin($lead, $rule),
            'whatsapp_template' => $this->sendWhatsappTemplate($lead, $rule, $config),
            default => null,
        };
    }

    private function notifyManagers(Lead $lead, LeadAutomationRule $rule): void
    {
        $managers = User::query()
            ->where('imobiliaria_id', $lead->imobiliaria_id)
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente']))
            ->get()
            ->filter(fn (User $u) => NotificationPreferences::wants($u, 'novo_lead'));

        if ($managers->isNotEmpty()) {
            Notification::send($managers, new NovoLeadRecebido($lead));
        }

        $this->log($lead, $rule, 'notify_manager');
    }

    private function assignRoundRobin(Lead $lead, LeadAutomationRule $rule): void
    {
        if ($lead->corretor_id) {
            return;
        }

        $imobiliaria = $lead->imobiliaria ?? $lead->imobiliaria()->first();

        if (! $imobiliaria) {
            return;
        }

        $corretorId = LeadAssignment::nextCorretor($imobiliaria);

        if ($corretorId) {
            $lead->update(['corretor_id' => $corretorId]);
        }

        $this->log($lead, $rule, 'assign_round_robin', ['corretor_id' => $corretorId]);
    }

    private function sendWhatsappTemplate(Lead $lead, LeadAutomationRule $rule, array $config): void
    {
        $template = (string) ($config['mensagem'] ?? 'Olá {{nome}}, recebemos seu contato!');

        $message = str_replace(
            ['{{nome}}', '{{email}}', '{{telefone}}'],
            [$lead->nome, $lead->email ?? '', $lead->telefone ?? ''],
            $template,
        );

        $sent = $this->whatsapp->sendToLead($lead, $message);

        $this->log($lead, $rule, 'whatsapp_template', ['sent' => $sent, 'mensagem' => $message]);
    }

    /**
     * @param  array<string, mixed>  $metadata
     */
    private function log(Lead $lead, LeadAutomationRule $rule, string $action, array $metadata = []): void
    {
        LeadAutomationLog::query()->create([
            'imobiliaria_id' => $lead->imobiliaria_id,
            'lead_id' => $lead->id,
            'rule_id' => $rule->id,
            'action' => $action,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    public static function seedDefaults(int $imobiliariaId): void
    {
        if (LeadAutomationRule::query()->where('imobiliaria_id', $imobiliariaId)->exists()) {
            return;
        }

        LeadAutomationRule::query()->create([
            'imobiliaria_id' => $imobiliariaId,
            'nome' => 'Atribuir corretor automaticamente',
            'trigger_event' => 'lead_created',
            'trigger_config' => null,
            'action' => 'assign_round_robin',
            'action_config' => null,
            'ativo' => true,
        ]);

        LeadAutomationRule::query()->create([
            'imobiliaria_id' => $imobiliariaId,
            'nome' => 'Alertar gerente em lead parado',
            'trigger_event' => 'lead_stale',
            'trigger_config' => ['hours' => config('imobplus.lead_sla_hours', 24)],
            'action' => 'notify_manager',
            'action_config' => null,
            'ativo' => true,
        ]);
    }
}
