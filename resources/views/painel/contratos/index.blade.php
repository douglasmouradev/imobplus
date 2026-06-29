@extends('layouts.painel')

@section('title', 'Contratos')

@section('content')
<div class="mx-auto max-w-6xl">
    <x-ui.page-header title="Contratos">
        <x-slot:actions><x-ui.button :href="route('painel.contratos.create')">Novo contrato</x-ui.button></x-slot:actions>
    </x-ui.page-header>
    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="ui-table-desktop overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-surface/50 text-ink-muted"><tr><th class="px-6 py-3 text-left">Tipo</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3 text-left">Proposta</th></tr></thead>
                <tbody class="divide-y">
                    @forelse ($contratos as $contrato)
                        <tr><td class="px-6 py-4"><a href="{{ route('painel.contratos.show', $contrato) }}" class="font-medium hover:text-accent">{{ $contrato->tipo->label() }}</a></td>
                        <td class="px-6 py-4"><x-ui.badge :variant="$contrato->status->badgeVariant()">{{ $contrato->status->label() }}</x-ui.badge></td>
                        <td class="px-6 py-4">{{ $contrato->proposta?->lead?->nome ?? '—' }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-10 text-center text-ink-muted">Nenhum contrato.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
    <div class="mt-6">{{ $contratos->links() }}</div>
</div>
@endsection
