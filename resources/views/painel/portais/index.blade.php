@extends('layouts.painel')

@section('title', 'Portais — Feed XML')

@section('content')
<div class="mx-auto max-w-5xl">
    <x-ui.page-header
        title="Portais imobiliários"
        description="Feed XML para integração com portais (ZAP, Viva Real, OLX, etc.)."
    />

    <x-ui.card class="mb-6 p-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">URL do feed</h2>
        <p class="mt-2 text-sm text-ink-muted">Cadastre esta URL no painel do portal parceiro.</p>
        <code class="mt-3 block break-all rounded-lg bg-surface px-4 py-3 text-sm">{{ $feedUrl }}</code>
        <div class="ui-action-row mt-4">
            <x-ui.button :href="$feedUrl" target="_blank" variant="secondary" size="sm">Abrir feed</x-ui.button>
        </div>
    </x-ui.card>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <x-ui.card class="p-5">
            <p class="text-sm text-ink-muted">Imóveis publicados</p>
            <p class="ui-stat-value mt-2">{{ $imoveisPublicados }}</p>
        </x-ui.card>
        <x-ui.card class="p-5">
            <p class="text-sm text-ink-muted">Sincronizados</p>
            <p class="ui-stat-value mt-2 text-accent">{{ $syncStats['synced'] ?? 0 }}</p>
        </x-ui.card>
        <x-ui.card class="p-5">
            <p class="text-sm text-ink-muted">Com erro</p>
            <p class="ui-stat-value mt-2 @if (($syncStats['error'] ?? 0) > 0) text-danger @endif">{{ $syncStats['error'] ?? 0 }}</p>
        </x-ui.card>
    </div>

    <x-ui.card class="mb-6 p-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Sincronização com portais</h2>
        <p class="mt-2 text-sm text-ink-muted">
            Portais: {{ implode(', ', array_map('strtoupper', $drivers ?? [])) }}.
            Configure chaves API em Configurações para push direto; sem chave, usa feed XML.
        </p>
        <form method="POST" action="{{ route('painel.portais.sync') }}" class="mt-4">
            @csrf
            <x-ui.button type="submit" size="sm">Sincronizar agora</x-ui.button>
        </form>
    </x-ui.card>

    @if ($issues !== [])
        <x-ui.card class="mb-6 overflow-hidden p-0">
            <div class="ui-card-header">
                <h2 class="text-base font-medium">Imóveis com pendências</h2>
            </div>
            <div class="divide-y divide-border-subtle">
                @foreach ($issues as $issue)
                    <div class="px-6 py-4">
                        <a href="{{ route('painel.imoveis.show', $issue['imovel_id']) }}" class="font-medium text-accent hover:underline">
                            {{ $issue['titulo'] }}
                        </a>
                        <ul class="mt-2 list-inside list-disc text-sm text-ink-muted">
                            @foreach ($issue['erros'] as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    @endif

    @if (($syncs ?? collect())->isNotEmpty())
        <x-ui.card class="mb-6 overflow-hidden p-0">
            <div class="ui-card-header">
                <h2 class="text-base font-medium">Status por imóvel e portal</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Imóvel</th>
                            <th>Portal</th>
                            <th>Status</th>
                            <th>Atualizado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($syncs as $sync)
                            <tr>
                                <td class="text-sm">{{ $sync->imovel?->titulo ?? '—' }}</td>
                                <td class="uppercase text-sm">{{ $sync->portal }}</td>
                                <td @class(['text-danger' => $sync->status === 'error', 'text-accent' => $sync->status === 'synced'])>{{ $sync->status }}</td>
                                <td class="text-sm text-ink-muted">{{ $sync->updated_at?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    @endif

    <x-ui.card class="overflow-hidden p-0">
        <div class="ui-card-header">
            <h2 class="text-base font-medium">Acessos ao feed XML</h2>
        </div>
        @if ($logs->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-ink-muted">Nenhum acesso ao feed registrado ainda.</p>
        @else
            <div class="overflow-x-auto">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Imóveis</th>
                            <th>Erros</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap text-sm">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $log->imoveis_count }}</td>
                                <td @class(['text-danger' => $log->erros_count > 0])>{{ $log->erros_count }}</td>
                                <td class="text-sm text-ink-muted">{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
