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
            'short_name' => Str($imobiliaria->nome)->limit(12, ''),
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
}
