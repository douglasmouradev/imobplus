@extends('layouts.painel')

@section('title', 'Comissões')

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-6xl">
    <x-ui.page-header title="Comissões" description="Repasse e pagamentos a corretores.">
        <x-slot:actions>
            @can('create', App\Models\Comissao::class)
                <x-ui.button :href="route('painel.comissoes.create')">Nova comissão</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    @if ($totais->isNotEmpty())
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            @foreach ($totais as $status => $total)
                <x-ui.card class="p-4"><p class="text-sm text-ink-muted">{{ ucfirst($status) }}</p><p class="ui-stat-value mt-1">{{ Money::format($total) }}</p></x-ui.card>
            @endforeach
        </div>
    @endif

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="ui-table-desktop overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b bg-surface/50 text-ink-muted"><tr><th class="px-6 py-3 text-left">Corretor</th><th class="px-6 py-3 text-left">Valor</th><th class="px-6 py-3 text-left">Status</th><th class="px-6 py-3"></th></tr></thead>
                <tbody class="divide-y">
                    @forelse ($comissoes as $comissao)
                        <tr>
                            <td class="px-6 py-4">{{ $comissao->corretor->name }}</td>
                            <td class="px-6 py-4">{{ Money::format($comissao->valor) }}</td>
                            <td class="px-6 py-4"><x-ui.badge :variant="$comissao->status_pagamento->badgeVariant()">{{ $comissao->status_pagamento->label() }}</x-ui.badge></td>
                            <td class="px-6 py-4 text-right">
                                @can('update', $comissao)
                                    @if ($comissao->status_pagamento->value === 'pendente')
                                        <form method="POST" action="{{ route('painel.comissoes.pagar', $comissao) }}" class="inline">@csrf @method('PATCH')<x-ui.button type="submit" size="sm" variant="secondary">Marcar pago</x-ui.button></form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-ink-muted">Nenhuma comissão.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
    <div class="mt-6">{{ $comissoes->links() }}</div>
</div>
@endsection
