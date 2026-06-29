@extends('layouts.painel')

@section('title', 'Novo cliente — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Novo cliente" description="Cadastre compradores, vendedores e locatários da sua carteira.">
        <x-slot:actions>
            <a href="{{ route('painel.clientes.index') }}" class="text-sm text-ink-muted transition hover:text-ink">← Clientes</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('painel.clientes.store') }}">
        @csrf
        @include('painel.clientes._form')
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Salvar cliente</x-ui.button>
            <x-ui.button :href="route('painel.clientes.index')" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
