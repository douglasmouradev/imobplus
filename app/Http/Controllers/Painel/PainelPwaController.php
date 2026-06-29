<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class PainelPwaController extends Controller
{
    public function manifest(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'name' => config('imobplus.name').' Painel',
            'short_name' => 'Imob+',
            'start_url' => route('painel.dashboard'),
            'scope' => '/painel/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#2d6a5e',
            'lang' => 'pt-BR',
            'icons' => [
                ['src' => asset('favicon/android-chrome-192x192.png'), 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => asset('favicon/android-chrome-512x512.png'), 'sizes' => '512x512', 'type' => 'image/png'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }

    public function serviceWorker(): Response
    {
        $js = <<<'JS'
const CACHE = 'imob-painel-v1';

self.addEventListener('install', (e) => {
    self.skipWaiting();
});

self.addEventListener('activate', (e) => {
    e.waitUntil(clients.claim());
});

self.addEventListener('push', (event) => {
    let data = { title: 'Imob+', body: 'Nova notificação', url: '/painel' };

    try {
        data = { ...data, ...JSON.parse(event.data?.text() || '{}') };
    } catch (_) {}

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: data.icon || '/favicon/android-chrome-192x192.png',
            badge: data.icon || '/favicon/android-chrome-192x192.png',
            data: { url: data.url || '/painel' },
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = event.notification.data?.url || '/painel';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
            for (const client of list) {
                if ('focus' in client) {
                    client.navigate(url);
                    return client.focus();
                }
            }

            if (clients.openWindow) {
                return clients.openWindow(url);
            }
        })
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') {
        return;
    }

    event.respondWith(
        fetch(event.request).catch(() => caches.match(event.request))
    );
});
JS;

        return response($js, 200, [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/',
        ]);
    }
}
