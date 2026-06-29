<?php

namespace App\Support;

use App\Jobs\DeliverWebhookJob;
use App\Models\WebhookEndpoint;

class WebhookDispatcher
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public static function dispatch(int $imobiliariaId, string $event, array $payload): void
    {
        WebhookEndpoint::query()
            ->where('imobiliaria_id', $imobiliariaId)
            ->where('ativo', true)
            ->get()
            ->each(fn (WebhookEndpoint $endpoint) => DeliverWebhookJob::dispatch(
                $endpoint->id,
                $event,
                $payload,
            ));
    }
}
