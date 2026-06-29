@extends('layouts.painel')

@section('title', 'Editar — '.$cliente->nome)

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Editar cliente">
        <x-slot:actions>
            <a href="{{ route('painel.clientes.show', $cliente) }}" class="text-sm text-ink-muted transition hover:text-ink">← {{ Str::limit($cliente->nome, 40) }}</a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('painel.clientes.update', $cliente) }}">
        @csrf @method('PUT')
        @include('painel.clientes._form', ['cliente' => $cliente])
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Atualizar</x-ui.button>
            <x-ui.button :href="route('painel.clientes.show', $cliente)" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
