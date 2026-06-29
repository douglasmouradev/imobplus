@extends('layouts.painel')

@section('title', 'Integrações')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Integrações" description="API REST e webhooks outbound (Enterprise)." />

    @if (session('plain_token'))
        <x-ui.card class="mb-6 border-accent/30 bg-accent/5 p-4">
            <p class="text-sm font-medium">Token de API (copie agora)</p>
            <code class="mt-2 block break-all rounded bg-surface p-3 text-xs">{{ session('plain_token') }}</code>
        </x-ui.card>
    @endif

    <x-ui.card class="mb-8 p-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Tokens de API</h2>
        <p class="mt-2 text-sm text-ink-muted">Use no header <code class="text-xs">Authorization: Bearer {token}</code> em <code class="text-xs">/api/v1</code>.</p>

        <form method="POST" action="{{ route('painel.integracoes.tokens.store') }}" class="mt-4 flex flex-wrap gap-3">
            @csrf
            <x-ui.input name="token_name" placeholder="Ex: ERP integração" class="min-w-[200px]" required />
            <x-ui.button type="submit" size="sm">Gerar token</x-ui.button>
        </form>

        @if ($tokens->isNotEmpty())
            <ul class="mt-6 divide-y text-sm">
                @foreach ($tokens as $token)
                    <li class="flex items-center justify-between py-3">
                        <div>
                            <p class="font-medium">{{ $token->name }}</p>
                            <p class="text-xs text-ink-muted">Criado {{ $token->created_at->diffForHumans() }}</p>
                        </div>
                        <form method="POST" action="{{ route('painel.integracoes.tokens.destroy', $token->id) }}">
                            @csrf @method('DELETE')
                            <x-ui.button type="submit" variant="ghost" size="sm">Revogar</x-ui.button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>

    <x-ui.card class="p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Webhooks</h2>
                <p class="mt-1 text-sm text-ink-muted">{{ $webhooksCount }} endpoint(s) configurado(s)</p>
            </div>
            <x-ui.button :href="route('painel.integracoes.webhooks.index')" variant="secondary" size="sm">Gerenciar</x-ui.button>
        </div>
    </x-ui.card>
</div>
@endsection
