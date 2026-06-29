@extends('layouts.painel')

@section('title', 'Propostas — '.config('imobplus.name'))

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-6xl">
    <x-ui.page-header title="Propostas" description="Negociações formalizadas com leads.">
        <x-slot:actions>
            @can('create', App\Models\Proposta::class)
                <x-ui.button :href="route('painel.propostas.create')">Nova proposta</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="ui-table-desktop overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-subtle bg-surface/50 text-ink-muted">
                    <tr><th class="px-6 py-3">Lead</th><th class="px-6 py-3">Imóvel</th><th class="px-6 py-3">Valor</th><th class="px-6 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($propostas as $proposta)
                        <tr class="hover:bg-surface/50">
                            <td class="px-6 py-4"><a href="{{ route('painel.propostas.show', $proposta) }}" class="font-medium hover:text-accent">{{ $proposta->lead->nome }}</a></td>
                            <td class="px-6 py-4">{{ $proposta->imovel->titulo }}</td>
                            <td class="px-6 py-4">{{ Money::format($proposta->valor_proposto) }}</td>
                            <td class="px-6 py-4"><x-ui.badge :variant="$proposta->status->badgeVariant()">{{ $proposta->status->label() }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-ink-muted">Nenhuma proposta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
    <div class="mt-6">{{ $propostas->links() }}</div>
</div>
@endsection
