@extends('layouts.painel')

@section('title', 'Visitas — '.config('imobplus.name'))

@section('content')
<div class="mx-auto max-w-6xl">
    <x-ui.page-header title="Agenda de visitas" description="Visitas agendadas com leads e imóveis.">
        <x-slot:actions>
            @can('create', App\Models\Visita::class)
                <x-ui.button :href="route('painel.visitas.create')">Agendar visita</x-ui.button>
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <form method="GET" class="ui-filter-bar mb-6">
        <x-ui.select name="status" label="Status">
            <option value="">Todos</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.button type="submit" variant="secondary" size="sm">Filtrar</x-ui.button>
    </form>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="ui-table-desktop overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-subtle bg-surface/50 text-ink-muted">
                    <tr>
                        <th class="px-6 py-3 font-medium">Data</th>
                        <th class="px-6 py-3 font-medium">Lead</th>
                        <th class="px-6 py-3 font-medium">Imóvel</th>
                        <th class="px-6 py-3 font-medium">Corretor</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($visitas as $visita)
                        <tr class="transition hover:bg-surface/50">
                            <td class="px-6 py-4">
                                <a href="{{ route('painel.visitas.show', $visita) }}" class="font-medium hover:text-accent">
                                    {{ $visita->agendada_para->format('d/m/Y H:i') }}
                                </a>
                            </td>
                            <td class="px-6 py-4">{{ $visita->lead->nome }}</td>
                            <td class="px-6 py-4 max-w-xs truncate">{{ $visita->imovel->titulo }}</td>
                            <td class="px-6 py-4">{{ $visita->corretor->name }}</td>
                            <td class="px-6 py-4"><x-ui.badge :variant="$visita->status->badgeVariant()">{{ $visita->status->label() }}</x-ui.badge></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-ink-muted">Nenhuma visita agendada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    <div class="mt-6">{{ $visitas->links() }}</div>
</div>
@endsection
