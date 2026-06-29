@extends('layouts.painel')

@section('title', 'Clientes — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-7xl">
    <x-ui.page-header
        title="Clientes"
        :description="$clientes->total().' cadastrados'"
    >
        <x-slot:actions>
            @can('create', App\Models\Cliente::class)
                <x-ui.button :href="route('painel.clientes.create')">Novo cliente</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" class="ui-filter-bar">
        <x-ui.input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por nome, e-mail ou telefone…" class="flex-1" />
        <x-ui.select name="tipo" class="lg:w-44">
            <option value="">Tipo</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->value }}" @selected(request('tipo') === $tipo->value)>{{ $tipo->label() }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.select name="corretor_id" class="lg:w-48">
            <option value="">Corretor</option>
            @foreach ($corretores as $corretor)
                <option value="{{ $corretor->id }}" @selected(request('corretor_id') == $corretor->id)>{{ $corretor->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.button type="submit" variant="secondary">Filtrar</x-ui.button>
    </form>

    @if ($clientes->isEmpty())
        <x-ui.card>
            <x-ui.empty-state
                title="Nenhum cliente encontrado"
                description="Cadastre clientes ou ajuste os filtros da busca."
                icon="default"
            >
                @can('create', App\Models\Cliente::class)
                    <x-ui.button :href="route('painel.clientes.create')" variant="ghost" size="sm">
                        Cadastrar primeiro cliente
                    </x-ui.button>
                @endcan
            </x-ui.empty-state>
        </x-ui.card>
    @else
        <x-ui.card :padding="false" class="overflow-hidden">
            <div class="ui-table-desktop overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border-subtle bg-surface/50 text-ink-muted">
                        <tr>
                            <th class="px-6 py-3 font-medium">Nome</th>
                            <th class="px-6 py-3 font-medium">Tipo</th>
                            <th class="px-6 py-3 font-medium">Contato</th>
                            <th class="px-6 py-3 font-medium">Corretor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($clientes as $cliente)
                            <tr class="transition hover:bg-surface/50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('painel.clientes.show', $cliente) }}" class="font-medium text-ink hover:text-accent">
                                        {{ $cliente->nome }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge variant="accent">{{ $cliente->tipo->label() }}</x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-ink-muted">{{ $cliente->contatoPrincipal() }}</td>
                                <td class="px-6 py-4 text-ink-muted">{{ $cliente->corretor?->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ui-cards-mobile">
                @foreach ($clientes as $cliente)
                    <a href="{{ route('painel.clientes.show', $cliente) }}" class="ui-data-card">
                        <div class="flex items-start justify-between gap-3">
                            <p class="font-medium text-ink">{{ $cliente->nome }}</p>
                            <x-ui.badge variant="accent">{{ $cliente->tipo->label() }}</x-ui.badge>
                        </div>
                        <p class="mt-2 text-sm text-ink-muted">{{ $cliente->contatoPrincipal() }}</p>
                        <p class="mt-2 text-xs text-ink-muted">Corretor: {{ $cliente->corretor?->name ?? '—' }}</p>
                    </a>
                @endforeach
            </div>
        </x-ui.card>

        @if ($clientes->hasPages())
            <div class="mt-8">{{ $clientes->links() }}</div>
        @endif
    @endif
</div>
@endsection
