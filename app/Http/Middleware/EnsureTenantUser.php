<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($user->isSuperAdmin()) {
            if ($request->routeIs('painel.perfil', 'painel.perfil.*', 'two-factor.*', 'user-profile-information.update', 'user-password.update')) {
                return $next($request);
            }

            return redirect()->route('admin.dashboard');
        }

        if ($user->imobiliaria) {
            TenantContext::set($user->imobiliaria);
        }

        if (TenantContext::get() === null) {
            abort(403, 'Imobiliária não identificada.');
        }

        if (! $user->imobiliaria->ativo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Sua imobiliária está inativa. Entre em contato com o suporte.']);
        }

        return $next($request);
    }
}
