@extends('layouts.painel')

@section('title', 'Editar lead')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Editar lead">
        <x-slot:actions>
            <a href="{{ route('painel.leads.show', $lead) }}" class="text-sm text-ink-muted">← {{ $lead->nome }}</a>
        </x-slot:actions>
    </x-ui.page-header>
    <form method="POST" action="{{ route('painel.leads.update', $lead) }}">
        @csrf @method('PUT')
        @include('painel.leads._form', ['lead' => $lead])
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Atualizar</x-ui.button>
            <x-ui.button :href="route('painel.leads.show', $lead)" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
    @can('delete', $lead)
        <form method="POST" action="{{ route('painel.leads.destroy', $lead) }}" class="mt-4" data-confirm="Excluir lead?">
            @csrf @method('DELETE')
            <x-ui.button type="submit" variant="danger" size="sm">Excluir lead</x-ui.button>
        </form>
    @endcan
</div>
@endsection
