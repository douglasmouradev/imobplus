<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function platform(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /painel',
            'Disallow: /admin',
            'Disallow: /assinatura',
            'Disallow: /cadastro',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function platformSitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('legal.privacidade'), 'priority' => '0.3'],
            ['loc' => route('legal.termos'), 'priority' => '0.3'],
            ['loc' => route('onboarding.signup'), 'priority' => '0.8'],
        ];

        return response()
            ->view('sitemap.platform', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
