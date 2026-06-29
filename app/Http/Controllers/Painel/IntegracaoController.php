<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegracaoController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('configuracoes.gerenciar'), 403);

        $tokens = $request->user()->tokens()->latest()->get();

        return view('painel.integracoes.index', [
            'tokens' => $tokens,
            'webhooksCount' => \App\Models\WebhookEndpoint::query()
                ->where('imobiliaria_id', $request->user()->imobiliaria_id)
                ->count(),
        ]);
    }

    public function storeToken(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->can('configuracoes.gerenciar'), 403);

        $request->validate(['token_name' => ['required', 'string', 'max:80']]);

        $token = $request->user()->createToken(
            $request->string('token_name')->toString(),
            ['api:read', 'api:write'],
            now()->addDays((int) config('imobplus.api_token_ttl_days', 365)),
        );

        return back()->with([
            'status' => 'Token criado. Copie agora — não será exibido novamente.',
            'plain_token' => $token->plainTextToken,
        ]);
    }

    public function destroyToken(Request $request, int $tokenId): RedirectResponse
    {
        abort_unless($request->user()?->can('configuracoes.gerenciar'), 403);

        $request->user()->tokens()->where('id', $tokenId)->delete();

        return back()->with('status', 'Token revogado.');
    }
}
