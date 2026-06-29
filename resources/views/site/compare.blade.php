@extends('layouts.site')

@section('title', 'Comparar imóveis')

@section('content')
<x-ui.page-header title="Comparar imóveis" description="Compare até 3 imóveis lado a lado." />

@if ($imoveis->isEmpty())
    <x-ui.card>
        <p class="text-sm text-ink-muted">Selecione imóveis no catálogo usando o botão &quot;Comparar&quot;.</p>
        <x-ui.button :href="route('site.imoveis', $imobiliaria->subdominio)" variant="secondary" size="sm" class="mt-4">Ver imóveis</x-ui.button>
    </x-ui.card>
@else
    <div class="overflow-x-auto">
        <table class="ui-table min-w-[640px]">
            <thead>
                <tr>
                    <th></th>
                    @foreach ($imoveis as $imovel)
                        <th>{{ $imovel->titulo }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="font-medium">Valor</td>
                    @foreach ($imoveis as $imovel)
                        <td>R$ {{ number_format((float) $imovel->valor, 2, ',', '.') }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="font-medium">Tipo</td>
                    @foreach ($imoveis as $imovel)
                        <td>{{ $imovel->tipo->label() }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="font-medium">Quartos</td>
                    @foreach ($imoveis as $imovel)
                        <td>{{ $imovel->quartos ?? '—' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="font-medium">Área</td>
                    @foreach ($imoveis as $imovel)
                        <td>{{ $imovel->area_m2 ? $imovel->area_m2.' m²' : '—' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td class="font-medium">Local</td>
                    @foreach ($imoveis as $imovel)
                        <td>{{ $imovel->bairro }}, {{ $imovel->cidade }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
@endif
@endsection
