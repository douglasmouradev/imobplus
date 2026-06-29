@extends('layouts.admin')

@section('title', 'Imobiliárias — Admin')

@section('content')
<div class="mx-auto max-w-6xl">
    <x-ui.page-header title="Imobiliárias" description="Gerencie tenants, status e suporte." />

    <form method="GET" class="ui-filter-bar">
        <x-ui.input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar por nome, e-mail ou subdomínio…" class="flex-1" />
        <x-ui.select name="status" class="sm:w-44">
            <option value="">Todos os status</option>
            <option value="ativo" @selected(request('status') === 'ativo')>Ativas</option>
            <option value="inativo" @selected(request('status') === 'inativo')>Inativas</option>
            <option value="trial" @selected(request('status') === 'trial')>Em trial</option>
        </x-ui.select>
        <x-ui.button type="submit" variant="secondary">Filtrar</x-ui.button>
    </form>

    <x-ui.card class="overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border-subtle bg-surface/50 text-ink-muted">
                    <tr>
                        <th class="px-6 py-3 font-medium">Imobiliária</th>
                        <th class="px-6 py-3 font-medium">Plano</th>
                        <th class="px-6 py-3 font-medium">Uso</th>
                        <th class="px-6 py-3 font-medium">Status</th>
                        <th class="px-6 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-subtle">
                    @forelse ($imobiliarias as $imobiliaria)
                        <tr class="transition hover:bg-surface/50">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.imobiliarias.show', $imobiliaria) }}" class="font-medium text-ink hover:text-accent">
                                    {{ $imobiliaria->nome }}
                                </a>
                                <p class="text-xs text-ink-muted">{{ $imobiliaria->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-ink-muted">{{ $imobiliaria->plano?->nome ?? '—' }}</td>
                            <td class="px-6 py-4 text-ink-muted">
                                {{ $imobiliaria->imoveis_count }} imóveis · {{ $imobiliaria->usuarios_count }} usuários
                            </td>
                            <td class="px-6 py-4">
                                @if ($imobiliaria->ativo)
                                    <x-ui.badge variant="accent">Ativa</x-ui.badge>
                                @else
                                    <x-ui.badge variant="danger">Inativa</x-ui.badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.imobiliarias.show', $imobiliaria) }}" class="text-sm text-accent hover:underline">Detalhes</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-ui.empty-state title="Nenhuma imobiliária encontrada" description="Ajuste os filtros ou aguarde novos cadastros." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    @if ($imobiliarias->hasPages())
        <div class="mt-6">
            {{ $imobiliarias->links() }}
        </div>
    @endif
</div>
@endsection
