@extends('layouts.admin')

@section('title', 'Visão geral — Admin')

@section('content')
<div class="mx-auto max-w-6xl">
    <x-ui.page-header
        :eyebrow="now()->translatedFormat('l, d \d\e F')"
        title="Visão geral"
        description="Métricas da plataforma em tempo real."
    />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.card>
            <p class="text-sm text-ink-muted">MRR estimado</p>
            <p class="ui-stat-value mt-2">R$ {{ number_format($metrics['mrr'], 2, ',', '.') }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ $metrics['assinaturas_ativas'] }} assinaturas ativas</p>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Imobiliárias</p>
            <p class="ui-stat-value mt-2">{{ $metrics['imobiliarias_total'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ $metrics['imobiliarias_ativas'] }} ativas · {{ $metrics['em_trial'] }} em trial</p>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Imóveis cadastrados</p>
            <p class="ui-stat-value mt-2">{{ $metrics['imoveis_total'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">Em todas as imobiliárias</p>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Usuários</p>
            <p class="ui-stat-value mt-2">{{ $metrics['usuarios_total'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ $metrics['planos_ativos'] }} planos disponíveis</p>
        </x-ui.card>
    </div>

    <x-ui.section title="Funil de ativação" class="mt-10">
        <div class="space-y-4">
            @php $maxFunnel = max(1, collect($activationFunnel)->max('total') ?? 1); @endphp
            @foreach ($activationFunnel as $step)
                <div>
                    <div class="flex items-center justify-between text-sm">
                        <span>{{ $step['etapa'] }}</span>
                        <span class="text-ink-muted">{{ $step['total'] }}</span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-surface">
                        <div class="h-full rounded-full bg-accent" style="width: {{ ($step['total'] / $maxFunnel) * 100 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.section>

    <div class="mt-10 grid gap-8 lg:grid-cols-3">
        <section class="ui-card overflow-hidden p-0 lg:col-span-2">
            <div class="ui-card-header flex items-center justify-between">
                <h2 class="text-base font-medium">Imobiliárias recentes</h2>
                <a href="{{ route('admin.imobiliarias.index') }}" class="text-sm font-medium text-accent hover:underline">Ver todas</a>
            </div>
            <div class="divide-y divide-border-subtle">
                @forelse ($recentes as $imobiliaria)
                    <a href="{{ route('admin.imobiliarias.show', $imobiliaria) }}"
                       class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-surface">
                        <div class="min-w-0">
                            <p class="truncate font-medium">{{ $imobiliaria->nome }}</p>
                            <p class="text-sm text-ink-muted">{{ $imobiliaria->subdominio }}.{{ config('imobplus.domain') }}</p>
                        </div>
                        <div class="shrink-0 text-right text-sm">
                            <p class="text-ink-muted">{{ $imobiliaria->plano?->nome ?? 'Sem plano' }}</p>
                            <p class="text-xs text-ink-muted">{{ $imobiliaria->imoveis_count }} imóveis · {{ $imobiliaria->usuarios_count }} usuários</p>
                        </div>
                    </a>
                @empty
                    <p class="px-6 py-10 text-center text-sm text-ink-muted">Nenhuma imobiliária cadastrada ainda.</p>
                @endforelse
            </div>
        </section>

        <x-ui.section title="Distribuição por plano">
            <div class="space-y-4">
                @forelse ($distribuicaoPlanos as $item)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span>{{ $item->plano }}</span>
                            <span class="text-ink-muted">{{ $item->total }}</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-surface">
                            @php $width = $metrics['imobiliarias_total'] > 0 ? ($item->total / $metrics['imobiliarias_total']) * 100 : 0; @endphp
                            <div class="h-full rounded-full bg-accent transition-all duration-500" style="width: {{ max($width, $item->total > 0 ? 8 : 0) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">Sem dados de planos.</p>
                @endforelse
            </div>
        </x-ui.section>
    </div>
</div>
@endsection
