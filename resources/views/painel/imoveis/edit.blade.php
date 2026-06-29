@extends('layouts.painel')

@section('title', 'Editar — '.$imovel->titulo)

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Editar imóvel">
        <x-slot:actions>
            <a href="{{ route('painel.imoveis.show', $imovel) }}" class="text-sm text-ink-muted transition hover:text-ink">← {{ Str::limit($imovel->titulo, 40) }}</a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($imovel->fotos->isNotEmpty())
        <x-ui.card class="mb-8">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Fotos atuais</h2>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($imovel->fotos as $foto)
                    <div class="relative overflow-hidden rounded-lg border border-border-subtle">
                        <img src="{{ $foto->url() }}" alt="" class="aspect-square w-full object-cover">
                        @if ($foto->capa)
                            <x-ui.badge variant="accent" class="absolute left-2 top-2">Capa</x-ui.badge>
                        @endif
                        <div class="flex gap-2 border-t border-border-subtle p-2">
                            @unless ($foto->capa)
                                <form method="POST" action="{{ route('painel.imoveis.fotos.capa', [$imovel, $foto]) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs font-medium text-accent">Capa</button>
                                </form>
                            @endunless
                            <form method="POST" action="{{ route('painel.imoveis.fotos.destroy', [$imovel, $foto]) }}" data-confirm="Remover esta foto?">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-danger">Excluir</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    @endif

    <form method="POST" action="{{ route('painel.imoveis.update', $imovel) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('painel.imoveis._form', ['imovel' => $imovel])
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Atualizar</x-ui.button>
            <x-ui.button :href="route('painel.imoveis.show', $imovel)" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
