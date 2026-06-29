<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscribed
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isSuperAdmin()) {
            return $next($request);
        }

        if (session('impersonator_id')) {
            $startedAt = session('impersonation_started_at');

            if ($startedAt && now()->timestamp - (int) $startedAt > 4 * 3600) {
                session()->forget(['impersonator_id', 'impersonation_started_at']);

                return redirect()
                    ->route('admin.impersonate.stop')
                    ->withErrors(['impersonate' => 'Sessão de suporte expirada após 4 horas.']);
            }

            return $next($request);
        }

        $imobiliaria = $request->user()?->imobiliaria;

        if (! $imobiliaria?->hasActiveAccess()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Assinatura ou período de trial expirado.',
                ], 402);
            }

            return redirect()
                ->route('billing.index')
                ->withErrors(['assinatura' => 'Assinatura ou período de trial expirado. Escolha um plano para continuar.']);
        }

        return $next($request);
    }
}
