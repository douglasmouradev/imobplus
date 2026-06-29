@extends('layouts.painel')

@section('title', 'Importar imóveis')

@section('content')
<div class="mx-auto max-w-2xl">
    <x-ui.page-header title="Importar imóveis" description="Envie um CSV com colunas: titulo, tipo, finalidade, valor, cidade, bairro, quartos, area_m2, descricao." />

    @if (! empty($import_errors))
        <div class="ui-alert-error mb-6">
            <ul class="list-inside list-disc text-sm">
                @foreach ($import_errors as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-ui.card>
        <form method="POST" action="{{ route('painel.importacao.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="file" name="csv" accept=".csv,text/csv" class="ui-input" required>
            <x-ui.button type="submit">Importar</x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
