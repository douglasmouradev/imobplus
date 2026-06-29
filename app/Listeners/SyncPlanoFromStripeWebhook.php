<?php

namespace App\Listeners;

use App\Models\Imobiliaria;
use App\Models\Plano;
use App\Models\StripeWebhookEvent;
use App\Models\User;
use App\Notifications\PaymentFailedNotification;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Events\WebhookReceived;

class SyncPlanoFromStripeWebhook
{
    public function handle(WebhookReceived $event): void
    {
        $payload = $event->payload;
        $type = $payload['type'] ?? null;
        $eventId = $payload['id'] ?? null;

        if ($eventId && StripeWebhookEvent::query()->where('event_id', $eventId)->exists()) {
            Log::info('stripe.webhook.duplicate', ['event_id' => $eventId]);

            return;
        }

        Log::info('stripe.webhook', ['type' => $type, 'event_id' => $eventId]);

        if ($type === 'customer.subscription.deleted') {
            $this->handleSubscriptionDeleted($payload['data']['object'] ?? null);
            $this->markProcessed($eventId, $type);

            return;
        }

        if ($type === 'invoice.payment_failed') {
            $this->handlePaymentFailed($payload['data']['object'] ?? null);
            $this->markProcessed($eventId, $type);

            return;
        }

        if (! in_array($type, ['customer.subscription.created', 'customer.subscription.updated'], true)) {
            return;
        }

        $subscription = $payload['data']['object'] ?? null;

        if (! $subscription) {
            return;
        }

        $imobiliaria = Cashier::findBillable($subscription['customer'] ?? null);

        if (! $imobiliaria instanceof Imobiliaria) {
            return;
        }

        $priceId = $subscription['items']['data'][0]['price']['id'] ?? null;

        if (! $priceId) {
            return;
        }

        $plano = Plano::query()->where('stripe_price_id', $priceId)->first();

        if ($plano) {
            $imobiliaria->update(['plano_id' => $plano->id]);
            Log::info('stripe.plano_synced', ['imobiliaria_id' => $imobiliaria->id, 'plano_id' => $plano->id]);
        }

        $this->markProcessed($eventId, $type);
    }

    /**
     * @param  array<string, mixed>|null  $subscription
     */
    private function handleSubscriptionDeleted(?array $subscription): void
    {
        if (! $subscription) {
            return;
        }

        $imobiliaria = Cashier::findBillable($subscription['customer'] ?? null);

        if (! $imobiliaria instanceof Imobiliaria) {
            return;
        }

        $imobiliaria->update(['plano_id' => null]);
        Log::warning('stripe.subscription_deleted', ['imobiliaria_id' => $imobiliaria->id]);
    }

    /**
     * @param  array<string, mixed>|null  $invoice
     */
    private function handlePaymentFailed(?array $invoice): void
    {
        if (! $invoice) {
            return;
        }

        $imobiliaria = Cashier::findBillable($invoice['customer'] ?? null);

        if (! $imobiliaria instanceof Imobiliaria) {
            return;
        }

        Log::warning('stripe.payment_failed', [
            'imobiliaria_id' => $imobiliaria->id,
            'invoice_id' => $invoice['id'] ?? null,
        ]);

        User::query()
            ->where('imobiliaria_id', $imobiliaria->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'dono'))
            ->each(fn (User $user) => $user->notify(new PaymentFailedNotification(
                $imobiliaria,
                $invoice['id'] ?? null,
            )));
    }

    private function markProcessed(?string $eventId, ?string $type): void
    {
        if (! $eventId) {
            return;
        }

        StripeWebhookEvent::query()->create([
            'event_id' => $eventId,
            'type' => (string) $type,
            'processed_at' => now(),
        ]);
    }
}
