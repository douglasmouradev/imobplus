<?php

namespace App\Http\Controllers\Webhooks;

use App\Enums\LeadInteracaoTipo;
use App\Enums\LeadOrigem;
use App\Enums\LeadEstagio;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadInteracao;
use App\Models\User;
use App\Services\TenantContext;
use App\Support\LeadAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WhatsAppWebhookController extends Controller
{
    public function evolution(Request $request): JsonResponse
    {
        $secret = config('imobplus.whatsapp.webhook_secret');

        if ($secret && $request->header('X-Imob-Webhook-Secret') !== $secret) {
            abort(403);
        }

        $payload = $request->all();
        $event = $payload['event'] ?? $payload['type'] ?? null;

        if (! in_array($event, ['messages.upsert', 'MESSAGES_UPSERT', 'message'], true)) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }

        $message = $payload['data'] ?? $payload['message'] ?? $payload;
        $fromMe = (bool) ($message['key']['fromMe'] ?? $message['fromMe'] ?? false);

        if ($fromMe) {
            return response()->json(['ok' => true]);
        }

        $phone = $this->extractPhone($message);
        $text = $this->extractText($message);

        if (! $phone || ! $text) {
            return response()->json(['ok' => true]);
        }

        $imobiliariaId = (int) ($request->query('imobiliaria') ?: 0);

        if (! $imobiliariaId) {
            return response()->json(['ok' => true, 'note' => 'imobiliaria query param required']);
        }

        $imobiliaria = \App\Models\Imobiliaria::query()->find($imobiliariaId);

        if (! $imobiliaria) {
            return response()->json(['ok' => false], 404);
        }

        TenantContext::set($imobiliaria);

        $lead = Lead::withoutGlobalScopes()
            ->where('imobiliaria_id', $imobiliariaId)
            ->where(function ($q) use ($phone) {
                $digits = preg_replace('/\D/', '', $phone);
                $q->where('telefone', 'like', '%'.substr($digits, -8).'%');
            })
            ->latest()
            ->first();

        if (! $lead) {
            $lead = Lead::withoutGlobalScopes()->create([
                'imobiliaria_id' => $imobiliariaId,
                'corretor_id' => LeadAssignment::nextCorretor($imobiliaria),
                'nome' => 'WhatsApp '.Str::limit($phone, 20),
                'telefone' => $phone,
                'origem' => LeadOrigem::WhatsApp,
                'estagio' => LeadEstagio::Novo,
                'observacoes' => 'Lead criado automaticamente via webhook WhatsApp.',
            ]);
        }

        LeadInteracao::query()->create([
            'lead_id' => $lead->id,
            'user_id' => null,
            'tipo' => LeadInteracaoTipo::Whatsapp->value,
            'conteudo' => '[recebido] '.$text,
            'realizada_em' => now(),
        ]);

        return response()->json(['ok' => true, 'lead_id' => $lead->id]);
    }

    /**
     * @param  array<string, mixed>  $message
     */
    private function extractPhone(array $message): ?string
    {
        $remote = $message['key']['remoteJid']
            ?? $message['from']
            ?? $message['remoteJid']
            ?? null;

        if (! is_string($remote)) {
            return null;
        }

        return preg_replace('/@.*/', '', $remote);
    }

    /**
     * @param  array<string, mixed>  $message
     */
    private function extractText(array $message): ?string
    {
        $text = $message['message']['conversation']
            ?? $message['message']['extendedTextMessage']['text']
            ?? $message['body']
            ?? $message['text']
            ?? null;

        return is_string($text) ? trim($text) : null;
    }
}
