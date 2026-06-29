@extends('layouts.painel')

@section('title', 'Nova comissão')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Nova comissão" />
    <form method="POST" action="{{ route('painel.comissoes.store') }}" class="space-y-5">
        @csrf
        <x-ui.select name="corretor_id" label="Corretor" required>
            @foreach ($corretores as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
        </x-ui.select>
        <x-ui.select name="contrato_id" label="Contrato (opcional)">
            <option value="">—</option>
            @foreach ($contratos as $contrato)<option value="{{ $contrato->id }}">#{{ $contrato->id }} — {{ $contrato->tipo->label() }}</option>@endforeach
        </x-ui.select>
        <x-ui.input name="valor" type="number" step="0.01" label="Valor" required />
        <x-ui.input name="percentual" type="number" step="0.01" label="Percentual (%)" />
        <x-ui.input name="vencimento" type="date" label="Vencimento" />
        <x-ui.button type="submit">Salvar</x-ui.button>
    </form>
</div>
@endsection
