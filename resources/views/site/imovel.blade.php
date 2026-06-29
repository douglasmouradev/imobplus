@extends('layouts.site')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@include('site.partials.meta-tags', $seo)
<x-site.json-ld-listing :imovel="$imovel" :imobiliaria="$imobiliaria" />

@section('content')
@php
    use App\Support\MediaUrl;
    use App\Support\Money;
    $fotos = $imovel->fotos;
    $youtubeEmbed = MediaUrl::youtubeEmbed($imovel->video_url);
    $whatsappUrl = $imobiliaria->whatsappUrl($imobiliaria->config('mensagem_whatsapp', 'Olá! Tenho interesse no imóvel: '.$imovel->titulo));
@endphp

<div class="mb-24 lg:mb-0" x-data="{ active: 0 }">
    <div class="grid gap-8 lg:grid-cols-5 lg:gap-10">
        <div class="lg:col-span-3">
            @if ($fotos->isNotEmpty())
                <div class="ui-site-gallery-main">
                    @foreach ($fotos as $index => $foto)
                        <img
                            x-show="active === {{ $index }}"
                            x-cloak
                            src="{{ route('site.imovel.foto', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel, 'foto' => $foto]) }}"
                            alt="{{ $imovel->titulo }}"
                            loading="lazy"
                            decoding="async"
                            class="h-full w-full object-cover"
                        >
                    @endforeach
                </div>
                @if ($fotos->count() > 1)
                    <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                        @foreach ($fotos as $index => $foto)
                            <button
                                type="button"
                                @click="active = {{ $index }}"
                                :class="active === {{ $index }} ? 'ui-site-gallery-thumb ui-site-gallery-thumb-active' : 'ui-site-gallery-thumb'"
                                aria-label="Foto {{ $index + 1 }}"
                            >
                                <img src="{{ route('site.imovel.foto', ['subdominio' => $imobiliaria->subdominio, 'imovel' => $imovel, 'foto' => $foto]) }}" alt="Miniatura {{ $index + 1 }} — {{ $imovel->titulo }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="ui-site-gallery-main ui-property-placeholder">
                    <svg class="h-16 w-16 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <x-ui.badge variant="accent">{{ $imovel->finalidade->label() }}</x-ui.badge>
            <h1 class="mt-4 text-2xl leading-tight sm:text-3xl">{{ $imovel->titulo }}</h1>
            <p class="ui-stat-value mt-4 text-2xl sm:text-3xl">{{ Money::format($imovel->valor) }}</p>

            @if ($imovel->enderecoCompleto())
                <p class="mt-3 text-sm text-ink-muted">{{ $imovel->enderecoCompleto() }}</p>
            @endif

            @if ($imovel->area_m2 || $imovel->quartos || $imovel->banheiros || $imovel->vagas)
                <dl class="ui-spec-grid mt-8">
                    @if ($imovel->area_m2)
                        <div class="ui-spec-item">
                            <dt>Área</dt>
                            <dd>{{ number_format($imovel->area_m2, 0, ',', '.') }} m²</dd>
                        </div>
                    @endif
                    @if ($imovel->quartos)
                        <div class="ui-spec-item">
                            <dt>Quartos</dt>
                            <dd>{{ $imovel->quartos }}</dd>
                        </div>
                    @endif
                    @if ($imovel->banheiros)
                        <div class="ui-spec-item">
                            <dt>Banheiros</dt>
                            <dd>{{ $imovel->banheiros }}</dd>
                        </div>
                    @endif
                    @if ($imovel->vagas)
                        <div class="ui-spec-item">
                            <dt>Vagas</dt>
                            <dd>{{ $imovel->vagas }}</dd>
                        </div>
                    @endif
                </dl>
            @endif

            @if ($imovel->corretor)
                <x-ui.card class="mt-8 p-4">
                    <p class="text-xs uppercase tracking-wider text-ink-muted">Corretor responsável</p>
                    <p class="mt-2 font-medium">{{ $imovel->corretor->name }}</p>
                </x-ui.card>
            @endif

            <div class="ui-action-row mt-8 hidden lg:flex">
                <x-ui.button :href="route('site.contato', $imobiliaria->subdominio).'?imovel='.$imovel->id">
                    Tenho interesse
                </x-ui.button>
                @if ($whatsappUrl)
                    <x-ui.button :href="$whatsappUrl" variant="secondary" target="_blank" rel="noopener">WhatsApp</x-ui.button>
                @endif
            </div>
        </div>
    </div>

    @if ($youtubeEmbed || $imovel->tour_virtual_url)
        <section class="mt-12 grid gap-6 lg:grid-cols-2">
            @if ($youtubeEmbed)
                <x-ui.card class="overflow-hidden p-0">
                    <div class="aspect-video">
                        <iframe src="{{ $youtubeEmbed }}" title="Vídeo — {{ $imovel->titulo }}" class="h-full w-full" allowfullscreen loading="lazy"></iframe>
                    </div>
                </x-ui.card>
            @endif
            @if ($imovel->tour_virtual_url)
                <x-ui.card class="flex flex-col justify-center p-6">
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Tour virtual</h2>
                    <p class="mt-2 text-sm text-ink-muted">Explore o imóvel em 360° ou realidade virtual.</p>
                    <x-ui.button :href="$imovel->tour_virtual_url" target="_blank" rel="noopener" class="mt-4 w-fit">Abrir tour</x-ui.button>
                </x-ui.card>
            @endif
        </section>
    @endif

    @if ($imovel->descricao || $imovel->caracteristicasItens())
        <section class="mt-12 grid gap-8 lg:grid-cols-2">
            @if ($imovel->descricao)
                <x-ui.card>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Descrição</h2>
                    <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-ink-muted sm:text-base">{{ $imovel->descricao }}</p>
                </x-ui.card>
            @endif
            @if ($imovel->caracteristicasItens())
                <x-ui.card>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Características</h2>
                    <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                        @foreach ($imovel->caracteristicasItens() as $item)
                            <li class="flex items-center gap-2 text-sm text-ink-muted">
                                <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>
            @endif
        </section>
    @endif

    <div class="ui-site-cta-bar">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="truncate text-sm font-medium">{{ $imovel->titulo }}</p>
                <p class="ui-stat-value text-lg">{{ Money::format($imovel->valor) }}</p>
            </div>
            <x-ui.button :href="route('site.contato', $imobiliaria->subdominio).'?imovel='.$imovel->id" size="sm">
                Tenho interesse
            </x-ui.button>
            @if ($whatsappUrl)
                <x-ui.button :href="$whatsappUrl" variant="secondary" size="sm" target="_blank" rel="noopener">WhatsApp</x-ui.button>
            @endif
        </div>
    </div>
</div>
@endsection
