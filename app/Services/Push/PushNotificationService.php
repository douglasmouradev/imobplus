<?php

namespace App\Services\Push;

use App\Models\Lead;
use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushNotificationService
{
    public function isConfigured(): bool
    {
        return filled(config('imobplus.push.vapid_public'))
            && filled(config('imobplus.push.vapid_private'));
    }

    /**
     * @param  Collection<int, User>  $users
     */
    public function notifyUsers(Collection $users, string $title, string $body, ?string $url = null): int
    {
        if (! $this->isConfigured() || $users->isEmpty()) {
            return 0;
        }

        $subscriptions = PushSubscription::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->get();

        if ($subscriptions->isEmpty()) {
            return 0;
        }

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'icon' => asset('favicon/android-chrome-192x192.png'),
        ], JSON_UNESCAPED_UNICODE);

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => config('imobplus.push.vapid_subject'),
                'publicKey' => config('imobplus.push.vapid_public'),
                'privateKey' => config('imobplus.push.vapid_private'),
            ],
        ]);

        $sent = 0;

        foreach ($subscriptions as $sub) {
            try {
                $report = $webPush->sendOneNotification(
                    Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?: 'aesgcm',
                    ]),
                    $payload,
                );

                if ($report->isSuccess()) {
                    $sent++;
                } elseif ($report->isSubscriptionExpired()) {
                    $sub->delete();
                }
            } catch (\Throwable $e) {
                Log::debug('Web push failed', ['subscription_id' => $sub->id, 'error' => $e->getMessage()]);
            }
        }

        return $sent;
    }

    public function notifyNewLead(Lead $lead): int
    {
        $users = User::query()
            ->where('imobiliaria_id', $lead->imobiliaria_id)
            ->where(function ($query) use ($lead) {
                $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['dono', 'gerente']));

                if ($lead->corretor_id) {
                    $query->orWhere('id', $lead->corretor_id);
                }
            })
            ->get()
            ->filter(fn (User $user) => \App\Support\NotificationPreferences::wants($user, 'novo_lead'));

        $url = route('painel.leads.show', $lead);

        return $this->notifyUsers(
            $users,
            'Novo lead: '.$lead->nome,
            $lead->imovel?->titulo ?? 'Sem imóvel vinculado',
            $url,
        );
    }
}
