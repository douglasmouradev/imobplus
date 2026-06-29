@extends('layouts.painel')

@section('title', 'Relatórios')

@section('content')
<div class="mx-auto max-w-6xl space-y-8">
    <x-ui.page-header title="Relatórios" description="Performance da equipe, funil e exportações." />

    <div class="ui-action-row">
        <x-ui.button :href="route('painel.relatorios.export.leads')" variant="secondary" size="sm">Exportar leads (CSV)</x-ui.button>
        <x-ui.button :href="route('painel.relatorios.export.imoveis')" variant="secondary" size="sm">Exportar imóveis (CSV)</x-ui.button>
        @can('viewAny', \App\Models\Comissao::class)
            <x-ui.button :href="route('painel.relatorios.export.comissoes')" variant="secondary" size="sm">Exportar comissões (CSV)</x-ui.button>
        @endcan
    </div>

    <x-ui.card>
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Funil de vendas</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($funil['etapas'] as $etapa)
                <div class="rounded-xl bg-surface p-4 text-center">
                    <p class="text-2xl font-semibold text-ink">{{ $etapa['total'] }}</p>
                    <p class="mt-1 text-xs text-ink-muted">{{ $etapa['nome'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-6 grid gap-4 text-sm sm:grid-cols-3">
            <p>Taxa visita: <strong>{{ $funil['taxa_visita'] }}%</strong></p>
            <p>Taxa proposta: <strong>{{ $funil['taxa_proposta'] }}%</strong></p>
            <p>Taxa fechamento: <strong>{{ $funil['taxa_fechamento'] }}%</strong></p>
        </div>
        @if ($funil['tempo_medio_fechamento_horas'])
            <p class="mt-4 text-sm text-ink-muted">Tempo médio até fechamento: {{ $funil['tempo_medio_fechamento_horas'] }} horas</p>
        @endif
    </x-ui.card>

    <x-ui.card>
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Funil de leads</h2>
        <div class="mt-6 space-y-3">
            @foreach ($conversao as $item)
                @php $pct = $conversao->max('total') > 0 ? round(($item['total'] / $conversao->max('total')) * 100) : 0; @endphp
                <div>
                    <div class="mb-1 flex justify-between text-sm">
                        <span>{{ $item['estagio'] }}</span>
                        <span class="text-ink-muted">{{ $item['total'] }}</span>
                    </div>
                    <div class="h-2 rounded-full bg-surface-muted">
                        <div class="h-2 rounded-full bg-accent" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Performance por corretor</h2>
            <ul class="mt-4 divide-y divide-border-subtle text-sm">
                @forelse ($corretores as $c)
                    <li class="flex justify-between py-3">
                        <span>{{ $c->name }}</span>
                        <span class="text-ink-muted">{{ $c->leads_fechados }} fechados · {{ $c->imoveis_ativos }} imóveis</span>
                    </li>
                @empty
                    <li class="py-4 text-ink-muted">Nenhum corretor cadastrado.</li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Imóveis parados (30+ dias)</h2>
            <ul class="mt-4 divide-y divide-border-subtle text-sm">
                @forelse ($imoveisParados as $imovel)
                    <li class="flex justify-between gap-4 py-3">
                        <a href="{{ route('painel.imoveis.show', $imovel) }}" class="truncate font-medium hover:text-accent">{{ $imovel->titulo }}</a>
                        <span class="shrink-0 text-ink-muted">{{ $imovel->updated_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="py-4 text-ink-muted">Nenhum imóvel parado.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
</div>
@endsection
