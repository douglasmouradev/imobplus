@extends('layouts.painel')

@section('title', 'Equipe')

@section('content')
<div class="mx-auto max-w-4xl">
    <x-ui.page-header
        title="Equipe"
        :description="$total.($limite ? ' / '.$limite.' usuários do plano' : ' membros')"
    >
        <x-slot:actions>
            @can('create', App\Models\User::class)
                @if ($limite === null || $total < $limite)
                    <x-ui.button :href="route('painel.equipe.create')">Adicionar membro</x-ui.button>
                @endif
            @endcan
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card :padding="false" class="overflow-hidden">
        <div class="ui-table-desktop overflow-x-auto">
            <table class="w-full text-sm">
            <thead class="border-b border-border-subtle bg-surface/50 text-ink-muted">
                <tr>
                    <th class="px-6 py-3 text-left font-medium">Nome</th>
                    <th class="px-6 py-3 text-left font-medium">E-mail</th>
                    <th class="px-6 py-3 text-left font-medium">Papel</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-subtle">
                @foreach ($membros as $membro)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $membro->name }}</td>
                        <td class="px-6 py-4 text-ink-muted">{{ $membro->email }}</td>
                        <td class="px-6 py-4">
                            @if ($membro->hasRole('dono'))
                                <x-ui.badge variant="accent">Dono</x-ui.badge>
                            @elseif ($membro->id === auth()->id())
                                <x-ui.badge>{{ $membro->getRoleNames()->first() }}</x-ui.badge>
                            @else
                                @can('update', $membro)
                                    <form method="POST" action="{{ route('painel.equipe.role', $membro) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="ui-select py-1 text-xs">
                                            <option value="gerente" @selected($membro->hasRole('gerente'))>Gerente</option>
                                            <option value="corretor" @selected($membro->hasRole('corretor'))>Corretor</option>
                                        </select>
                                    </form>
                                @else
                                    {{ $membro->getRoleNames()->first() }}
                                @endcan
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @can('delete', $membro)
                                <form method="POST" action="{{ route('painel.equipe.destroy', $membro) }}" data-confirm="Remover membro?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-danger">Remover</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        <div class="ui-cards-mobile">
            @foreach ($membros as $membro)
                <div class="ui-data-card">
                    <p class="font-medium text-ink">{{ $membro->name }}</p>
                    <p class="mt-1 text-sm text-ink-muted">{{ $membro->email }}</p>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            @if ($membro->hasRole('dono'))
                                <x-ui.badge variant="accent">Dono</x-ui.badge>
                            @elseif ($membro->id === auth()->id())
                                <x-ui.badge>{{ $membro->getRoleNames()->first() }}</x-ui.badge>
                            @else
                                @can('update', $membro)
                                    <form method="POST" action="{{ route('painel.equipe.role', $membro) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="ui-select py-1 text-xs">
                                            <option value="gerente" @selected($membro->hasRole('gerente'))>Gerente</option>
                                            <option value="corretor" @selected($membro->hasRole('corretor'))>Corretor</option>
                                        </select>
                                    </form>
                                @else
                                    <x-ui.badge>{{ $membro->getRoleNames()->first() }}</x-ui.badge>
                                @endcan
                            @endif
                        </div>
                        @can('delete', $membro)
                            <form method="POST" action="{{ route('painel.equipe.destroy', $membro) }}" data-confirm="Remover membro?">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-danger">Remover</button>
                            </form>
                        @endcan
                    </div>
                </div>
            @endforeach
        </div>
    </x-ui.card>

    @if ($membros->hasPages())
        <div class="mt-4">{{ $membros->links() }}</div>
    @endif
</div>
@endsection
