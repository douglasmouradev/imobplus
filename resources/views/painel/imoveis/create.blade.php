@extends('layouts.painel')

@section('title', 'Novo imóvel — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header
        title="Novo imóvel"
        description="Preencha os dados para publicar no seu portfólio."
    >
        <x-slot:actions>
            <a href="{{ route('painel.imoveis.index') }}" class="text-sm text-ink-muted transition hover:text-ink">← Imóveis</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('painel.imoveis.store') }}" enctype="multipart/form-data">
        @csrf
        @include('painel.imoveis._form')
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Salvar imóvel</x-ui.button>
            <x-ui.button :href="route('painel.imoveis.index')" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
