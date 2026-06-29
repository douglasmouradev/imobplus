<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\PortalFeedLog;
use App\Services\TenantContext;
use App\Support\PortalFeedBuilder;
use App\Support\PortalFeedValidator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalFeedController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();
        $imoveis = PortalFeedBuilder::published($imobiliaria);
        $issues = PortalFeedValidator::validate($imoveis);
        $syncService = app(\App\Services\Portals\PortalSyncService::class);

        return view('painel.portais.index', [
            'imobiliaria' => $imobiliaria,
            'feedUrl' => route('site.feed', $imobiliaria->subdominio),
            'imoveisPublicados' => $imoveis->count(),
            'issues' => $issues,
            'logs' => PortalFeedLog::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->latest()
                ->limit(20)
                ->get(),
            'syncStats' => $syncService->statsFor($imobiliaria),
            'syncs' => \App\Models\ImovelPortalSync::query()
                ->where('imobiliaria_id', $imobiliaria->id)
                ->with('imovel')
                ->latest('updated_at')
                ->limit(30)
                ->get(),
            'drivers' => array_keys($syncService->enabledDrivers()),
        ]);
    }

    public function sync(Request $request): \Illuminate\Http\RedirectResponse
    {
        $this->authorize('configuracoes.gerenciar');

        $imobiliaria = TenantContext::get();
        $count = app(\App\Services\Portals\PortalSyncService::class)->syncImobiliaria($imobiliaria);

        return back()->with('status', "Sincronização concluída para {$count} imóveis.");
    }
}
