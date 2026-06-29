<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiIpAllowlist
{
    public function handle(Request $request, Closure $next): Response
    {
        $imobiliaria = TenantContext::get() ?? $request->user()?->imobiliaria;
        $allowed = $imobiliaria?->config('api_allowed_ips');

        if (! is_array($allowed) || $allowed === []) {
            return $next($request);
        }

        $ip = $request->ip();

        if (! in_array($ip, $allowed, true)) {
            abort(403, 'IP não autorizado para API.');
        }

        return $next($request);
    }
}
