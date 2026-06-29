@extends('layouts.painel')

@section('title', 'Novo contrato')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header title="Novo contrato" />
    <form method="POST" action="{{ route('painel.contratos.store') }}" class="space-y-5">
        @csrf
        @if ($proposta)
            <input type="hidden" name="proposta_id" value="{{ $proposta->id }}">
            <x-ui.card class="p-4 text-sm">Proposta aceita: {{ $proposta->lead->nome }} — {{ $proposta->imovel->titulo }}</x-ui.card>
        @else
            <x-ui.select name="proposta_id" label="Proposta aceita (opcional)">
                <option value="">—</option>
                @foreach ($propostas as $p)
                    <option value="{{ $p->id }}">{{ $p->lead->nome }}</option>
                @endforeach
            </x-ui.select>
        @endif
        <x-ui.select name="tipo" label="Tipo" required>
            @foreach (\App\Enums\ContratoTipo::cases() as $tipo)
                <option value="{{ $tipo->value }}">{{ $tipo->label() }}</option>
            @endforeach
        </x-ui.select>
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input name="locador_nome" label="Locador / Vendedor" required value="{{ old('locador_nome') }}" />
            <x-ui.input name="locador_documento" label="CPF/CNPJ locador" value="{{ old('locador_documento') }}" />
            <x-ui.input name="locatario_nome" label="Locatário / Comprador" required value="{{ old('locatario_nome', $proposta?->lead?->nome) }}" />
            <x-ui.input name="locatario_documento" label="CPF/CNPJ locatário" value="{{ old('locatario_documento') }}" />
        </div>
        <x-ui.input name="valor" type="number" step="0.01" label="Valor" required value="{{ old('valor', $proposta?->valor_proposto) }}" />
        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.input name="inicio" type="date" label="Início" />
            <x-ui.input name="fim" type="date" label="Fim" />
        </div>
        <x-ui.textarea name="clausulas" label="Cláusulas" rows="5">{{ old('clausulas') }}</x-ui.textarea>
        <x-ui.button type="submit">Criar contrato</x-ui.button>
    </form>
</div>
@endsection
