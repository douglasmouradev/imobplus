@extends('layouts.painel')

@section('title', $imovel->titulo)

@section('content')
@php use App\Support\Money; use App\Support\ImovelCaracteristicas; use App\Support\ProcessingStatus; @endphp
<div class="mx-auto max-w-5xl">
    <x-ui.breadcrumbs :items="[
        ['label' => 'Imóveis', 'url' => route('painel.imoveis.index')],
        ['label' => $imovel->titulo],
    ]" />

    <div class="ui-detail-header">
        <div class="min-w-0">
            <h1>{{ $imovel->titulo }}</h1>
            <p class="mt-2 text-sm text-ink-muted sm:text-base">{{ $imovel->enderecoCompleto() }}</p>
        </div>
        <div class="ui-action-row">
            @can('update', $imovel)
                <x-ui.button :href="route('painel.imoveis.edit', $imovel)" variant="secondary" size="sm">Editar</x-ui.button>
            @endcan
            @can('delete', $imovel)
                <form method="POST" action="{{ route('painel.imoveis.destroy', $imovel) }}" data-confirm="Excluir este imóvel permanentemente?">
                    @csrf @method('DELETE')
                    <x-ui.button type="submit" variant="danger" size="sm">Excluir</x-ui.button>
                </form>
            @endcan
        </div>
    </div>

    @if ($imovel->fotos->contains(fn ($f) => ProcessingStatus::isFotoProcessing($f->id)))
        <div class="ui-alert-error mb-6 text-sm" role="status">
            Processando fotos em segundo plano… <a href="{{ url()->current() }}" class="font-medium underline">Atualizar</a>
        </div>
    @endif

    @if ($imovel->fotos->isNotEmpty())
        <div class="mb-8 grid gap-3 sm:grid-cols-4">
            @php $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first(); @endphp
            <div class="ui-card overflow-hidden p-0 sm:col-span-2 sm:row-span-2">
                <img src="{{ $capa->url() }}" alt="{{ $imovel->titulo }}" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover sm:min-h-[280px] sm:aspect-auto sm:h-full">
            </div>
            @foreach ($imovel->fotos->where('id', '!=', $capa->id)->take(4) as $foto)
                <div class="ui-card overflow-hidden p-0">
                    <img src="{{ $foto->url() }}" alt="Foto de {{ $imovel->titulo }}" loading="lazy" decoding="async" class="aspect-[4/3] w-full object-cover">
                </div>
            @endforeach
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-ui.card>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge variant="accent">{{ $imovel->finalidade->label() }}</x-ui.badge>
                    <x-ui.badge>{{ $imovel->tipo->label() }}</x-ui.badge>
                    <x-ui.badge>{{ $imovel->status->label() }}</x-ui.badge>
                    @if ($imovel->publicado_em)
                        <x-ui.badge variant="success">Publicado</x-ui.badge>
                    @endif
                </div>
                <p class="ui-stat-value mt-6 text-2xl sm:text-4xl">{{ Money::format($imovel->valor) }}</p>
                @if ($imovel->valorCondominio() || $imovel->valorIptu())
                    <div class="mt-3 flex flex-wrap gap-4 text-sm text-ink-muted">
                        @if ($imovel->valorCondominio())
                            <span>Condomínio: {{ Money::format($imovel->valorCondominio()) }}</span>
                        @endif
                        @if ($imovel->valorIptu())
                            <span>IPTU: {{ Money::format($imovel->valorIptu()) }}/ano</span>
                        @endif
                    </div>
                @endif
                @if ($imovel->descricao)
                    <div class="mt-6 border-t border-border-subtle pt-6">
                        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Descrição</h2>
                        <p class="mt-3 whitespace-pre-line leading-relaxed text-ink-muted">{{ $imovel->descricao }}</p>
                    </div>
                @endif
            </x-ui.card>

            @if ($imovel->caracteristicasItens())
                <x-ui.card>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Características</h2>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($imovel->caracteristicasItens() as $item)
                            <li class="rounded-lg bg-surface px-3 py-1.5 text-sm">{{ ImovelCaracteristicas::opcoes()[$item] ?? $item }}</li>
                        @endforeach
                    </ul>
                </x-ui.card>
            @endif
        </div>

        <div class="space-y-6">
            <x-ui.card>
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Detalhes</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    @if ($imovel->area_m2)
                        <div class="flex justify-between"><dt class="text-ink-muted">Área</dt><dd>{{ number_format($imovel->area_m2, 0, ',', '.') }} m²</dd></div>
                    @endif
                    @if ($imovel->quartos)
                        <div class="flex justify-between"><dt class="text-ink-muted">Quartos</dt><dd>{{ $imovel->quartos }}</dd></div>
                    @endif
                    @if ($imovel->banheiros)
                        <div class="flex justify-between"><dt class="text-ink-muted">Banheiros</dt><dd>{{ $imovel->banheiros }}</dd></div>
                    @endif
                    @if ($imovel->vagas)
                        <div class="flex justify-between"><dt class="text-ink-muted">Vagas</dt><dd>{{ $imovel->vagas }}</dd></div>
                    @endif
                    <div class="flex justify-between"><dt class="text-ink-muted">CEP</dt><dd>{{ $imovel->endereco['cep'] ?? '—' }}</dd></div>
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Corretor</h2>
                @if ($imovel->corretor)
                    <p class="mt-4 font-medium">{{ $imovel->corretor->name }}</p>
                    <p class="text-sm text-ink-muted">{{ $imovel->corretor->email }}</p>
                @else
                    <p class="mt-4 text-sm text-ink-muted">Nenhum corretor atribuído</p>
                @endif
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
