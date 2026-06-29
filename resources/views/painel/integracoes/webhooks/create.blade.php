@extends('layouts.painel')

@section('title', 'Novo webhook')

@section('content')
<div class="mx-auto max-w-2xl">
    <x-ui.page-header title="Novo webhook" />
    <form method="POST" action="{{ route('painel.integracoes.webhooks.store') }}" class="space-y-5">
        @csrf
        <x-ui.input name="url" type="url" label="URL de destino" required placeholder="https://seu-sistema.com/webhooks/imob" />
        <fieldset>
            <legend class="text-sm font-medium">Eventos</legend>
            <div class="mt-2 space-y-2 text-sm">
                @foreach ($eventos as $evento)
                    <label class="flex items-center gap-2"><input type="checkbox" name="events[]" value="{{ $evento }}" checked> {{ $evento }}</label>
                @endforeach
            </div>
        </fieldset>
        <x-ui.button type="submit">Salvar</x-ui.button>
    </form>
</div>
@endsection
