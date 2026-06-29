<?php

namespace App\Jobs;

use App\Models\WebhookEndpoint;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeliverWebhookJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(
        public int $endpointId,
        public string $event,
        /** @var array<string, mixed> */
        public array $payload,
    ) {}

    public function handle(): void
    {
        $endpoint = WebhookEndpoint::query()->where('ativo', true)->find($this->endpointId);

        if (! $endpoint) {
            return;
        }

        if ($endpoint->events && ! in_array($this->event, $endpoint->events, true)) {
            return;
        }

        $body = json_encode($this->payload, JSON_THROW_ON_ERROR);
        $signature = hash_hmac('sha256', $body, $endpoint->secret);

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'X-Imob-Event' => $this->event,
                    'X-Imob-Signature' => $signature,
                ])
                ->withBody($body, 'application/json')
                ->post($endpoint->url);

            $endpoint->deliveries()->create([
                'event' => $this->event,
                'payload' => $this->payload,
                'response_status' => $response->status(),
                'response_body' => mb_substr($response->body(), 0, 2000),
                'attempts' => $this->attempts(),
                'delivered_at' => $response->successful() ? now() : null,
            ]);

            if (! $response->successful()) {
                $this->fail(new \RuntimeException('Webhook returned '.$response->status()));
            }
        } catch (\Throwable $e) {
            Log::warning('webhook.delivery_failed', [
                'endpoint_id' => $endpoint->id,
                'event' => $this->event,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
