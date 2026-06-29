<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdminTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->isSuperAdmin()) {
            abort(403);
        }

        if (! $user->two_factor_secret || ! $user->two_factor_confirmed_at) {
            $allowed = $request->routeIs(
                'painel.perfil',
                'painel.perfil.2fa',
                'two-factor.*',
                'user-profile-information.update',
                'user-password.update',
                'logout',
            );

            if ($allowed) {
                return $next($request);
            }

            return redirect()
                ->route('painel.perfil.2fa')
                ->withErrors(['two_factor' => 'Ative a autenticação em dois fatores para acessar o painel admin.']);
        }

        return $next($request);
    }
}
