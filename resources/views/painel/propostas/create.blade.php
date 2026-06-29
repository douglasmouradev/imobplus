@extends('layouts.painel')

@section('title', 'Nova proposta')

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Nova proposta" />
    <form method="POST" action="{{ route('painel.propostas.store') }}" class="space-y-5">
        @csrf
        <x-ui.select name="lead_id" label="Lead" required>
            <option value="">Selecione</option>
            @foreach ($leads as $lead)
                <option value="{{ $lead->id }}" @selected(old('lead_id', $selectedLeadId) == $lead->id)>{{ $lead->nome }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="imovel_id" label="Imóvel" required>
            @foreach ($imoveis as $imovel)
                <option value="{{ $imovel->id }}" @selected(old('imovel_id', $selectedImovelId) == $imovel->id)>{{ $imovel->titulo }} — {{ Money::format($imovel->valor) }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.input name="valor_proposto" type="number" step="0.01" label="Valor proposto" required />
        <x-ui.textarea name="observacao" label="Observação inicial" rows="3">{{ old('observacao') }}</x-ui.textarea>
        <x-ui.button type="submit">Salvar proposta</x-ui.button>
    </form>
</div>
@endsection
