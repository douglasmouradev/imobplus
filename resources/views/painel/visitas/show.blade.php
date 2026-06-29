@extends('layouts.painel')

@section('title', 'Visita — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="ui-detail-header">
        <div class="min-w-0">
            <a href="{{ route('painel.visitas.index') }}" class="text-sm text-ink-muted">← Visitas</a>
            <h1>{{ $visita->agendada_para->format('d/m/Y \à\s H:i') }}</h1>
            <x-ui.badge :variant="$visita->status->badgeVariant()" class="mt-3">{{ $visita->status->label() }}</x-ui.badge>
            <div class="mt-4">
                <x-ui.button :href="route('painel.visitas.ics', $visita)" variant="secondary" size="sm">Adicionar ao calendário (.ics)</x-ui.button>
            </div>
        </div>
        @can('delete', $visita)
            <form method="POST" action="{{ route('painel.visitas.destroy', $visita) }}" data-confirm="Remover esta visita?">
                @csrf @method('DELETE')
                <x-ui.button type="submit" variant="danger" size="sm">Excluir</x-ui.button>
            </form>
        @endcan
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Detalhes</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Lead</dt><dd><a href="{{ route('painel.leads.show', $visita->lead) }}" class="text-accent hover:underline">{{ $visita->lead->nome }}</a></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Imóvel</dt><dd><a href="{{ route('painel.imoveis.show', $visita->imovel) }}" class="text-accent hover:underline">{{ $visita->imovel->titulo }}</a></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Corretor</dt><dd>{{ $visita->corretor->name }}</dd></div>
            </dl>
        </x-ui.card>

        @can('update', $visita)
            <x-ui.card>
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Atualizar status</h2>
                <form method="POST" action="{{ route('painel.visitas.status', $visita) }}" class="mt-4 space-y-4">
                    @csrf @method('PATCH')
                    <x-ui.select name="status" label="Status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($visita->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.button type="submit" size="sm">Salvar status</x-ui.button>
                </form>
            </x-ui.card>
        @endcan
    </div>

    @if ($visita->notas)
        <x-ui.card class="mt-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Observações</h2>
            <p class="mt-4 whitespace-pre-line text-sm text-ink-muted">{{ $visita->notas }}</p>
        </x-ui.card>
    @endif
</div>
@endsection
