@extends('layouts.painel')

@section('title', 'Webhook')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('painel.integracoes.webhooks.index') }}" class="text-sm text-ink-muted">← Webhooks</a>
    <x-ui.card class="mt-4 p-6">
        <p class="text-sm"><strong>URL:</strong> {{ $webhook->url }}</p>
        <p class="mt-2 text-sm"><strong>Secret:</strong> <code class="text-xs">{{ $webhook->secret }}</code></p>
        <p class="mt-2 text-xs text-ink-muted">Assinatura HMAC-SHA256 no header X-Imob-Signature</p>
    </x-ui.card>

    <x-ui.card class="mt-6 p-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Últimas entregas</h2>
        <ul class="mt-4 space-y-2 text-sm">
            @forelse ($deliveries as $delivery)
                <li class="flex justify-between border-b border-border-subtle pb-2">
                    <span>{{ $delivery->event }}</span>
                    <span class="text-ink-muted">{{ $delivery->response_status ?? '—' }} · {{ $delivery->created_at->format('d/m H:i') }}</span>
                </li>
            @empty
                <li class="text-ink-muted">Nenhuma entrega ainda.</li>
            @endforelse
        </ul>
    </x-ui.card>
</div>
@endsection
