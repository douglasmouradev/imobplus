@extends('layouts.painel')

@section('title', 'Imóveis — '.config('imobplus.name'))

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-7xl">
    <x-ui.page-header
        title="Imóveis"
        :description="$imoveis->total().' cadastrados'"
    >
        <x-slot:actions>
            @can('create', App\Models\Imovel::class)
                <x-ui.button :href="route('painel.imoveis.create')">Novo imóvel</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" class="ui-filter-bar">
        <x-ui.input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Buscar por título…"
            class="flex-1"
        />
        <x-ui.select name="finalidade" class="lg:w-40">
            <option value="">Finalidade</option>
            <option value="venda" @selected(request('finalidade') === 'venda')>Venda</option>
            <option value="aluguel" @selected(request('finalidade') === 'aluguel')>Aluguel</option>
        </x-ui.select>
        <x-ui.select name="status" class="lg:w-40">
            <option value="">Status</option>
            <option value="disponivel" @selected(request('status') === 'disponivel')>Disponível</option>
            <option value="reservado" @selected(request('status') === 'reservado')>Reservado</option>
            <option value="vendido" @selected(request('status') === 'vendido')>Vendido</option>
            <option value="alugado" @selected(request('status') === 'alugado')>Alugado</option>
        </x-ui.select>
        <x-ui.select name="corretor_id" class="lg:w-48">
            <option value="">Corretor</option>
            @foreach ($corretores as $corretor)
                <option value="{{ $corretor->id }}" @selected(request('corretor_id') == $corretor->id)>{{ $corretor->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.button type="submit" variant="secondary">Filtrar</x-ui.button>
    </form>

    @if ($imoveis->isEmpty())
        <x-ui.card class="py-4">
            <x-ui.empty-state
                icon="property"
                title="Nenhum imóvel encontrado"
                description="Cadastre seu primeiro imóvel para começar a publicar no site."
            >
                @can('create', App\Models\Imovel::class)
                    <x-ui.button :href="route('painel.imoveis.create')" size="sm">Cadastrar imóvel</x-ui.button>
                @endcan
            </x-ui.empty-state>
        </x-ui.card>
    @else
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($imoveis as $imovel)
                @php
                    $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first();
                @endphp
                <article class="group ui-card ui-card-hover overflow-hidden p-0">
                    <a href="{{ route('painel.imoveis.show', $imovel) }}" class="block">
                        <div class="ui-property-card-image">
                            @if ($capa)
                                <img src="{{ $capa->url() }}" alt="{{ $imovel->titulo }}" loading="lazy" decoding="async">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-ink-muted">Sem foto</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-2">
                                <x-ui.badge variant="accent">{{ $imovel->finalidade->label() }}</x-ui.badge>
                                <x-ui.badge>{{ $imovel->status->label() }}</x-ui.badge>
                            </div>
                            <h2 class="mt-3 font-medium leading-snug line-clamp-2">{{ $imovel->titulo }}</h2>
                            <p class="mt-1 text-sm text-ink-muted">{{ $imovel->endereco['bairro'] ?? '' }}, {{ $imovel->endereco['cidade'] ?? '' }}</p>
                            <p class="ui-stat-value mt-4">{{ Money::format($imovel->valor) }}</p>
                            <div class="mt-3 flex flex-wrap gap-3 text-xs text-ink-muted">
                                @if ($imovel->area_m2)<span>{{ number_format($imovel->area_m2, 0, ',', '.') }} m²</span>@endif
                                @if ($imovel->quartos)<span>{{ $imovel->quartos }} quartos</span>@endif
                                @if ($imovel->vagas)<span>{{ $imovel->vagas }} vagas</span>@endif
                            </div>
                            @if ($imovel->corretor)
                                <p class="mt-4 border-t border-border-subtle pt-3 text-xs text-ink-muted">
                                    Corretor: <span class="text-ink">{{ $imovel->corretor->name }}</span>
                                </p>
                            @endif
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        @if ($imoveis->hasPages())
            <div class="mt-8">{{ $imoveis->links() }}</div>
        @endif
    @endif
</div>
@endsection
