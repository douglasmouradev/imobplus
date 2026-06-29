<?php

namespace App\Http\Middleware;

use App\Services\TenantContext;
use App\Support\PlanFeatures;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $imobiliaria = TenantContext::get() ?? $request->user()?->imobiliaria;

        if (! PlanFeatures::has($imobiliaria, $feature)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Este recurso não está disponível no seu plano atual.',
                ], 403);
            }

            return redirect()
                ->route('billing.index')
                ->with('status', 'Este recurso não está disponível no seu plano atual.');
        }

        return $next($request);
    }
}
