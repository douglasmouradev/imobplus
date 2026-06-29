<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureImpersonating
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('impersonator_id')) {
            abort(403, 'Nenhuma sessão de suporte ativa.');
        }

        return $next($request);
    }
}
