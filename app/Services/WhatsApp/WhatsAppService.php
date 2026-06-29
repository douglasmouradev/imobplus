<?php

namespace App\Services\WhatsApp;

use App\Models\Imobiliaria;
use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendMessage(Imobiliaria $imobiliaria, string $phone, string $message): bool
    {
        $driver = config('imobplus.whatsapp.driver', 'link');

        return match ($driver) {
            'evolution' => $this->sendViaEvolution($phone, $message),
            default => false,
        };
    }

    public function sendToLead(Lead $lead, string $message): bool
    {
        if (! $lead->telefone) {
            return false;
        }

        $imobiliaria = $lead->imobiliaria ?? $lead->imobiliaria()->first();

        if (! $imobiliaria) {
            return false;
        }

        return $this->sendMessage($imobiliaria, $lead->telefone, $message);
    }

    public function buildUrl(Imobiliaria $imobiliaria, string $phone, string $message): ?string
    {
        $number = preg_replace('/\D/', '', $phone);

        if ($number === '') {
            return null;
        }

        if (! str_starts_with($number, '55')) {
            $number = '55'.$number;
        }

        return 'https://wa.me/'.$number.'?text='.urlencode($message);
    }

    public function isApiEnabled(): bool
    {
        return config('imobplus.whatsapp.driver') === 'evolution'
            && filled(config('imobplus.whatsapp.evolution_url'));
    }

    private function sendViaEvolution(string $phone, string $message): bool
    {
        $baseUrl = rtrim((string) config('imobplus.whatsapp.evolution_url'), '/');
        $instance = config('imobplus.whatsapp.evolution_instance');
        $apiKey = config('imobplus.whatsapp.evolution_api_key');

        if (! $baseUrl || ! $instance || ! $apiKey) {
            return false;
        }

        $number = preg_replace('/\D/', '', $phone);

        try {
            $response = Http::timeout(15)
                ->withHeaders(['apikey' => $apiKey])
                ->post("{$baseUrl}/message/sendText/{$instance}", [
                    'number' => $number,
                    'text' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('WhatsApp Evolution API failed', ['error' => $e->getMessage()]);

            return false;
        }
    }
}
