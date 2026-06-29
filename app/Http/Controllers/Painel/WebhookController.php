<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Integracoes\WebhookRequest;
use App\Models\WebhookDelivery;
use App\Models\WebhookEndpoint;
use App\Services\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WebhookController extends Controller
{
    public function index(): View
    {
        $this->authorizeIntegracoes();

        return view('painel.integracoes.webhooks.index', [
            'webhooks' => WebhookEndpoint::query()
                ->where('imobiliaria_id', TenantContext::id())
                ->withCount('deliveries')
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeIntegracoes();

        return view('painel.integracoes.webhooks.create', [
            'eventos' => ['lead.created', 'lead.updated', 'imovel.published'],
        ]);
    }

    public function store(WebhookRequest $request): RedirectResponse
    {
        $this->authorizeIntegracoes();

        WebhookEndpoint::query()->create([
            'imobiliaria_id' => TenantContext::id(),
            'url' => $request->string('url')->toString(),
            'secret' => Str::random(40),
            'events' => $request->input('events', []),
            'ativo' => true,
        ]);

        return redirect()->route('painel.integracoes.webhooks.index')->with('status', 'Webhook cadastrado.');
    }

    public function show(WebhookEndpoint $webhook): View
    {
        $this->authorizeIntegracoes();
        abort_unless($webhook->imobiliaria_id === TenantContext::id(), 404);

        return view('painel.integracoes.webhooks.show', [
            'webhook' => $webhook,
            'deliveries' => WebhookDelivery::query()
                ->where('webhook_endpoint_id', $webhook->id)
                ->latest()
                ->limit(50)
                ->get(),
        ]);
    }

    public function destroy(WebhookEndpoint $webhook): RedirectResponse
    {
        $this->authorizeIntegracoes();
        abort_unless($webhook->imobiliaria_id === TenantContext::id(), 404);

        $webhook->delete();

        return redirect()->route('painel.integracoes.webhooks.index')->with('status', 'Webhook removido.');
    }

    private function authorizeIntegracoes(): void
    {
        abort_unless(auth()->user()?->can('configuracoes.gerenciar'), 403);
    }
}
