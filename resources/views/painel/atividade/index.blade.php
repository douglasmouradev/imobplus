@extends('layouts.painel')

@section('title', 'Atividade')

@section('content')
<div class="mx-auto max-w-5xl">
    <x-ui.page-header title="Registro de atividade" description="Auditoria de ações no painel." />

    <form method="GET" class="ui-filter-bar mb-6">
        <x-ui.input name="acao" value="{{ request('acao') }}" placeholder="Filtrar por ação…" class="flex-1" />
        <x-ui.select name="user_id" class="sm:w-48">
            <option value="">Todos os usuários</option>
            @foreach ($usuarios as $u)
                <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
            @endforeach
        </x-ui.select>
        <x-ui.button type="submit" variant="secondary">Filtrar</x-ui.button>
    </form>

    <x-ui.card class="overflow-x-auto p-0">
        <table class="ui-table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Usuário</th>
                    <th>Ação</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap text-sm text-ink-muted">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->usuario?->name ?? '—' }}</td>
                        <td><code class="text-xs">{{ $log->acao }}</code></td>
                        <td class="text-sm text-ink-muted">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-ink-muted">Nenhum registro.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-ui.card>

    @if ($logs->hasPages())
        <div class="mt-6">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
