@extends('layouts.site')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@include('site.partials.meta-tags', $seo)

@section('content')
<div class="ui-site-hero rounded-2xl px-6 py-12 sm:px-10 sm:py-16">
    <div class="max-w-2xl">
        <p class="text-sm font-medium uppercase tracking-[0.2em] text-accent">Imobiliária premium</p>
        <h1 class="mt-4 text-3xl leading-tight sm:text-4xl">{{ $imobiliaria->nome }}</h1>
        <p class="mt-4 text-base text-ink-muted sm:text-lg">Encontre o imóvel ideal com quem entende do mercado premium.</p>
        <div class="ui-action-row mt-8">
            <x-ui.button :href="route('site.imoveis', $imobiliaria->subdominio)">Ver imóveis</x-ui.button>
            <x-ui.button :href="route('site.contato', $imobiliaria->subdominio)" variant="secondary">Fale conosco</x-ui.button>
        </div>
    </div>
</div>

@if ($destaques->isNotEmpty())
    <section class="mt-16">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-2xl">Destaques</h2>
            <a href="{{ route('site.imoveis', $imobiliaria->subdominio) }}" class="text-sm font-medium text-accent hover:underline">Ver todos</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($destaques as $imovel)
                <x-site.property-card :imovel="$imovel" :imobiliaria="$imobiliaria" />
            @endforeach
        </div>
    </section>
@else
    <x-ui.empty-state
        class="mt-16"
        icon="property"
        title="Em breve, novos imóveis"
        description="Estamos preparando nosso portfólio. Entre em contato para saber mais."
    >
        <x-ui.button :href="route('site.contato', $imobiliaria->subdominio)" variant="secondary" size="sm">Fale conosco</x-ui.button>
    </x-ui.empty-state>
@endif
@endsection
