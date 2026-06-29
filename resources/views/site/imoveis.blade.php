@extends('layouts.site')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@include('site.partials.meta-tags', $seo)

@section('content')
@php use App\Enums\TipoImovel; @endphp
<x-ui.page-header title="Imóveis" :description="$imoveis->total().' disponíveis'" />

<form method="GET" class="ui-filter-bar ui-filter-bar-wrap">
    <x-ui.input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por título, bairro ou cidade…" class="flex-1 min-w-[12rem]" />
    <x-ui.select name="finalidade" class="sm:w-40">
        <option value="">Finalidade</option>
        <option value="venda" @selected(request('finalidade') === 'venda')>Venda</option>
        <option value="aluguel" @selected(request('finalidade') === 'aluguel')>Aluguel</option>
    </x-ui.select>
    <x-ui.select name="tipo" class="sm:w-40">
        <option value="">Tipo</option>
        @foreach (TipoImovel::cases() as $tipo)
            <option value="{{ $tipo->value }}" @selected(request('tipo') === $tipo->value)>{{ $tipo->label() }}</option>
        @endforeach
    </x-ui.select>
    <x-ui.select name="quartos" class="sm:w-36">
        <option value="">Quartos</option>
        @foreach ([1, 2, 3, 4] as $qtd)
            <option value="{{ $qtd }}" @selected(request('quartos') == $qtd)>{{ $qtd }}+</option>
        @endforeach
    </x-ui.select>
    <x-ui.input type="number" name="preco_min" value="{{ request('preco_min') }}" placeholder="Preço mín." class="sm:w-32" min="0" step="1000" />
    <x-ui.input type="number" name="preco_max" value="{{ request('preco_max') }}" placeholder="Preço máx." class="sm:w-32" min="0" step="1000" />
    <x-ui.input type="search" name="cidade" value="{{ request('cidade') }}" placeholder="Cidade" class="sm:w-36" />
    <x-ui.input type="search" name="bairro" value="{{ request('bairro') }}" placeholder="Bairro" class="sm:w-36" />
    <x-ui.button type="submit" variant="secondary">Filtrar</x-ui.button>
    @if (request()->hasAny(['q', 'finalidade', 'tipo', 'quartos', 'preco_min', 'preco_max', 'cidade', 'bairro']))
        <x-ui.button :href="route('site.imoveis', $imobiliaria->subdominio)" variant="ghost">Limpar</x-ui.button>
    @endif
</form>

<div class="mb-4 flex justify-end">
    <button type="button" id="site-map-locate" class="rounded-lg border border-border-subtle bg-white px-3 py-2 text-sm text-ink-muted hover:text-ink">
        Perto de mim
    </button>
</div>
<div id="site-map" class="mb-8 h-80 w-full overflow-hidden rounded-xl border border-border-subtle" aria-label="Mapa de imóveis"></div>
<script>window.__imobMapDataUrl = @json(route('site.map.data', $imobiliaria->subdominio));</script>

@if ($imoveis->isEmpty())
    <x-ui.card class="py-4">
        <x-ui.empty-state
            icon="property"
            title="Nenhum imóvel encontrado"
            description="Tente outros filtros ou volte mais tarde."
        >
            <x-ui.button :href="route('site.contato', $imobiliaria->subdominio)" variant="secondary" size="sm">Fale conosco</x-ui.button>
        </x-ui.empty-state>
    </x-ui.card>
@else
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($imoveis as $imovel)
            <x-site.property-card :imovel="$imovel" :imobiliaria="$imobiliaria" />
        @endforeach
    </div>

    @if ($imoveis->hasPages())
        <div class="mt-8">{{ $imoveis->links() }}</div>
    @endif
@endif
@endsection
