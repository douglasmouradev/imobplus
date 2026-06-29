<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\PortalFeedLog;
use App\Services\TenantContext;
use App\Support\PortalFeedBuilder;
use App\Support\PortalFeedValidator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PortalFeedController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $imobiliaria = TenantContext::get();
        $imoveis = PortalFeedBuilder::published($imobiliaria);
        $issues = PortalFeedValidator::validate($imoveis);

        PortalFeedLog::query()->create([
            'imobiliaria_id' => $imobiliaria->id,
            'evento' => 'feed.request',
            'imoveis_count' => $imoveis->count(),
            'erros_count' => count($issues),
            'detalhes' => ['issues' => array_slice($issues, 0, 10)],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()
            ->view('site.feed-xml', compact('imobiliaria', 'imoveis'))
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=600');
    }
}
