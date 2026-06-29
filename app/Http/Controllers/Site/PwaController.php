<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\TenantContext;
use Illuminate\Http\Response;

class PwaController extends Controller
{
    public function manifest(): Response
    {
        $imobiliaria = TenantContext::get();

        return response()->json([
            'name' => $imobiliaria->nome,
            'short_name' => \Illuminate\Support\Str::limit($imobiliaria->nome, 12, ''),
            'start_url' => route('site.home', $imobiliaria->subdominio),
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => $imobiliaria->config('cor_primaria', '#2d6a5e'),
            'lang' => 'pt-BR',
            'icons' => [
                ['src' => route('site.logo', $imobiliaria->subdominio), 'sizes' => '192x192', 'type' => 'image/png'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }

    public function serviceWorker(): Response
    {
        $js = <<<'JS'
self.addEventListener('install', (e) => { self.skipWaiting(); });
self.addEventListener('activate', (e) => { e.waitUntil(clients.claim()); });
self.addEventListener('fetch', (e) => {
  if (e.request.mode === 'navigate') {
    e.respondWith(fetch(e.request).catch(() => caches.match(e.request)));
  }
});
JS;

        return response($js, 200, [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/',
        ]);
    }
}
