<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\TenantContext;
use App\Support\PortalFeedBuilder;
use Illuminate\Http\Response;

class PortalFeedController extends Controller
{
    public function __invoke(): Response
    {
        $imobiliaria = TenantContext::get();
        $imoveis = PortalFeedBuilder::published($imobiliaria);

        return response()
            ->view('site.feed-xml', compact('imobiliaria', 'imoveis'))
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=600');
    }
}
