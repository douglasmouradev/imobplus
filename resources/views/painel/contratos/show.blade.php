@extends('layouts.painel')

@section('title', 'Contrato #'.$contrato->id)

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-4xl">
    <div class="ui-detail-header">
        <div>
            <a href="{{ route('painel.contratos.index') }}" class="text-sm text-ink-muted">← Contratos</a>
            <h1>{{ $contrato->tipo->label() }}</h1>
            <x-ui.badge :variant="$contrato->status->badgeVariant()" class="mt-3">{{ $contrato->status->label() }}</x-ui.badge>
        </div>
        <x-ui.button :href="route('painel.contratos.pdf', $contrato)" variant="secondary" size="sm" target="_blank">PDF</x-ui.button>
    </div>

    <x-ui.card class="mt-6 p-6 text-sm space-y-2">
        <p><strong>Locador:</strong> {{ $contrato->campos_dinamicos['locador_nome'] ?? '—' }}</p>
        <p><strong>Locatário:</strong> {{ $contrato->campos_dinamicos['locatario_nome'] ?? '—' }}</p>
        <p><strong>Valor:</strong> {{ Money::format($contrato->campos_dinamicos['valor'] ?? 0) }}</p>
    </x-ui.card>

    @can('create', App\Models\Comissao::class)
        <x-ui.card class="mt-6 p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Gerar comissão</h2>
            <form method="POST" action="{{ route('painel.contratos.comissao', $contrato) }}" class="mt-4 grid gap-4 sm:grid-cols-3">
                @csrf
                <x-ui.select name="corretor_id" label="Corretor" required>
                    @foreach (\App\Models\User::query()->where('imobiliaria_id', auth()->user()->imobiliaria_id)->whereHas('roles', fn($q)=>$q->whereIn('name',['dono','gerente','corretor']))->get() as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input name="percentual" type="number" step="0.01" label="Percentual (%)" required value="3" />
                <div class="flex items-end"><x-ui.button type="submit" size="sm">Gerar</x-ui.button></div>
            </form>
        </x-ui.card>
    @endcan
</div>
@endsection
