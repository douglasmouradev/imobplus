<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $imobiliaria = TenantContext::get() ?? $user?->imobiliaria;

        if (! $user || ! $imobiliaria) {
            return $next($request);
        }

        if (! $imobiliaria->config('require_2fa', false)) {
            return $next($request);
        }

        $requiredRoles = $imobiliaria->config('require_2fa_roles', ['dono', 'gerente']);

        if ($user->hasAnyRole($requiredRoles) && ! $user->two_factor_confirmed_at) {
            if ($request->routeIs('painel.perfil*', 'two-factor.*', 'logout')) {
                return $next($request);
            }

            return redirect()
                ->route('painel.perfil.2fa')
                ->with('status', 'Sua imobiliária exige autenticação em dois fatores.');
        }

        return $next($request);
    }
}
