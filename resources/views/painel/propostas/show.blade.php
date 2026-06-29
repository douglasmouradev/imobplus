@extends('layouts.painel')

@section('title', 'Proposta #'.$proposta->id)

@section('content')
@php use App\Support\Money; use App\Support\PlanFeatures; @endphp
<div class="mx-auto max-w-4xl">
    <x-ui.breadcrumbs :items="[
        ['label' => 'Propostas', 'url' => route('painel.propostas.index')],
        ['label' => 'Proposta #'.$proposta->id],
    ]" />

    @if ($pdfGenerating ?? false)
        <div class="ui-alert-error mb-6 text-sm" role="status">
            Gerando PDF… <a href="{{ url()->current() }}" class="font-medium underline">Atualizar página</a>
        </div>
    @endif

    <div class="ui-detail-header">
        <div>
            <h1>Proposta #{{ $proposta->id }}</h1>
            <x-ui.badge :variant="$proposta->status->badgeVariant()" class="mt-3">{{ $proposta->status->label() }}</x-ui.badge>
        </div>
        <div class="ui-action-row">
            <x-ui.button :href="route('painel.propostas.pdf', $proposta)" variant="secondary" size="sm" target="_blank">PDF</x-ui.button>
            @if ($proposta->status->value === 'aceita' && ! $proposta->contrato && PlanFeatures::has(auth()->user()->imobiliaria, 'propostas'))
                <x-ui.button :href="route('painel.contratos.create', ['proposta_id' => $proposta->id])" size="sm">Gerar contrato</x-ui.button>
            @endif
        </div>
    </div>

    <x-ui.card class="mt-6 p-6">
        <dl class="grid gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-ink-muted">Lead</dt><dd class="font-medium">{{ $proposta->lead->nome }}</dd></div>
            <div><dt class="text-ink-muted">Imóvel</dt><dd class="font-medium">{{ $proposta->imovel->titulo }}</dd></div>
            <div><dt class="text-ink-muted">Valor</dt><dd class="ui-stat-value text-xl">{{ Money::format($proposta->valor_proposto) }}</dd></div>
        </dl>
    </x-ui.card>

    @can('update', $proposta)
        <x-ui.card class="mt-6 p-6">
            <form method="POST" action="{{ route('painel.propostas.status', $proposta) }}" class="space-y-4">
                @csrf @method('PATCH')
                <x-ui.select name="status" label="Status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($proposta->status === $status)>{{ $status->label() }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.textarea name="observacao" label="Observação" rows="2"></x-ui.textarea>
                <x-ui.button type="submit" size="sm">Atualizar</x-ui.button>
            </form>
        </x-ui.card>
    @endcan
</div>
@endsection
