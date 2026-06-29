<?php

namespace App\Http\Middleware;

use App\Models\Imobiliaria;
use App\Services\TenantContext;
use App\Support\TenantResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyImobiliaria
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $baseDomain = config('imobplus.domain');

        if ($baseDomain && str_ends_with($host, $baseDomain) && $host !== $baseDomain) {
            $subdominio = str_replace('.'.$baseDomain, '', $host);

            if (! in_array($subdominio, ['app', 'www', 'admin'], true)) {
                $imobiliaria = TenantResolver::findBySubdominio($subdominio);

                if ($imobiliaria) {
                    $this->bindTenant($request, $imobiliaria);
                }
            }
        }

        if (TenantContext::get() === null) {
            $imobiliaria = TenantResolver::findByHost($host);

            if ($imobiliaria) {
                $this->bindTenant($request, $imobiliaria);
            }
        }

        if (TenantContext::get() === null && $request->route('subdominio')) {
            $imobiliaria = TenantResolver::findBySubdominio($request->route('subdominio'));

            if ($imobiliaria) {
                $this->bindTenant($request, $imobiliaria);
            }
        }

        if ($request->user()?->imobiliaria && TenantContext::get() === null) {
            TenantContext::set($request->user()->imobiliaria);
        }

        return $next($request);
    }

    private function bindTenant(Request $request, Imobiliaria $imobiliaria): void
    {
        TenantContext::set($imobiliaria);
        $request->attributes->set('imobiliaria', $imobiliaria);
    }
}
