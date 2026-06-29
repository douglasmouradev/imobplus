@extends('layouts.painel')

@section('title', 'Pipeline de leads — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-[1400px]">
    <x-ui.page-header title="Pipeline de leads" description="Acompanhe oportunidades por estágio.">
        <x-slot:actions>
            @can('create', App\Models\Lead::class)
                <x-ui.button :href="route('painel.leads.create')">Novo lead</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <p data-lead-polling="{{ route('painel.leads.polling') }}" class="ui-alert-error mb-4 hidden text-sm"></p>

    <p class="ui-kanban-hint hidden md:block">Arraste os cards entre colunas ou deslize para ver todos os estágios →</p>
    <p class="mb-4 text-sm text-ink-muted md:hidden">Use o seletor de estágio em cada card ou a lista abaixo.</p>

    <div class="ui-kanban hidden md:grid" data-kanban data-kanban-column-url="{{ route('painel.leads.kanban.column') }}">
        @foreach ($estagios as $estagio)
            <div @class(['ui-kanban-col', $estagio->columnClass()]) data-estagio="{{ $estagio->value }}">
                <div class="ui-kanban-col-header">
                    <h2 class="text-sm font-medium">{{ $estagio->label() }}</h2>
                    <x-ui.badge :variant="$estagio->badgeVariant()">{{ ($totais[$estagio->value] ?? 0) }}</x-ui.badge>
                </div>
                @if (($totais[$estagio->value] ?? 0) > $limitePorColuna)
                    <p class="mb-2 px-1 text-xs text-ink-muted">Exibindo {{ $limitePorColuna }} de {{ $totais[$estagio->value] }}</p>
                @endif
                <div class="space-y-3" data-kanban-list>
                    @forelse ($colunas[$estagio->value] as $lead)
                        <div
                            class="ui-kanban-card"
                            data-lead-id="{{ $lead->id }}"
                            data-update-url="{{ route('painel.leads.estagio', $lead) }}"
                            @can('update', $lead) data-kanban-draggable @endcan
                        >
                            <a href="{{ route('painel.leads.show', $lead) }}" class="font-medium hover:text-accent">{{ $lead->nome }}</a>
                            @if ($lead->imovel)
                                <p class="mt-1 text-xs text-ink-muted line-clamp-1">{{ $lead->imovel->titulo }}</p>
                            @endif
                            <p class="mt-2 text-xs text-ink-muted">{{ $lead->email ?? $lead->telefone ?? '—' }}</p>
                            @can('update', $lead)
                                <form method="POST" action="{{ route('painel.leads.estagio', $lead) }}" class="mt-3">
                                    @csrf @method('PATCH')
                                    <x-ui.select name="estagio" onchange="this.form.submit()" class="py-1.5 text-xs">
                                        @foreach ($estagios as $opt)
                                            <option value="{{ $opt->value }}" @selected($lead->estagio === $opt)>{{ $opt->label() }}</option>
                                        @endforeach
                                    </x-ui.select>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="rounded-lg border border-dashed border-border px-3 py-6 text-center text-xs text-ink-muted">Vazio</p>
                    @endforelse
                </div>
                @if (($totais[$estagio->value] ?? 0) > $limitePorColuna)
                    <button
                        type="button"
                        class="mt-3 w-full rounded-lg border border-border-subtle py-2 text-xs text-ink-muted hover:bg-surface/50"
                        data-kanban-load-more
                        data-estagio="{{ $estagio->value }}"
                        data-offset="{{ $limitePorColuna }}"
                    >Carregar mais</button>
                @endif
            </div>
        @endforeach
    </div>

    <div class="space-y-6 md:hidden">
        @foreach ($estagios as $estagio)
            <x-ui.card class="p-4">
                <h2 class="text-sm font-medium">{{ $estagio->label() }} ({{ $totais[$estagio->value] ?? 0 }})</h2>
                <ul class="mt-3 space-y-2">
                    @forelse ($colunas[$estagio->value] as $lead)
                        <li class="rounded-lg border border-border-subtle p-3 text-sm">
                            <a href="{{ route('painel.leads.show', $lead) }}" class="font-medium hover:text-accent">{{ $lead->nome }}</a>
                            <p class="mt-1 text-xs text-ink-muted">{{ $lead->email ?? $lead->telefone ?? '—' }}</p>
                        </li>
                    @empty
                        <li class="text-xs text-ink-muted">Vazio</li>
                    @endforelse
                </ul>
            </x-ui.card>
        @endforeach
    </div>
</div>
@endsection
