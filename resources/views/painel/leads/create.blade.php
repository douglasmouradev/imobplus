@extends('layouts.painel')

@section('title', 'Novo lead')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Novo lead">
        <x-slot:actions>
            <a href="{{ route('painel.leads.index') }}" class="text-sm text-ink-muted hover:text-ink">← Leads</a>
        </x-slot:actions>
    </x-ui.page-header>
    <form method="POST" action="{{ route('painel.leads.store') }}">
        @csrf
        @include('painel.leads._form')
        <div class="ui-action-row mt-8">
            <x-ui.button type="submit">Salvar</x-ui.button>
            <x-ui.button :href="route('painel.leads.index')" variant="secondary">Cancelar</x-ui.button>
        </div>
    </form>
</div>
@endsection
