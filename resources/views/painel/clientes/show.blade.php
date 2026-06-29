@extends('layouts.painel')

@section('title', $cliente->nome)

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="ui-detail-header">
        <div class="min-w-0">
            <a href="{{ route('painel.clientes.index') }}" class="text-sm text-ink-muted transition hover:text-ink">← Clientes</a>
            <h1>{{ $cliente->nome }}</h1>
            <div class="mt-3 flex flex-wrap gap-2">
                <x-ui.badge variant="accent">{{ $cliente->tipo->label() }}</x-ui.badge>
            </div>
        </div>
        <div class="ui-action-row">
            @can('update', $cliente)
                <x-ui.button :href="route('painel.clientes.edit', $cliente)" variant="secondary" size="sm">Editar</x-ui.button>
            @endcan
            @can('delete', $cliente)
                <form method="POST" action="{{ route('painel.clientes.anonymize', $cliente) }}"
                    data-confirm="Anonimizar dados pessoais deste cliente?">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm">Anonimizar (LGPD)</x-ui.button>
                </form>
                <form method="POST" action="{{ route('painel.clientes.destroy', $cliente) }}" data-confirm="Excluir este cliente?">
                    @csrf @method('DELETE')
                    <x-ui.button type="submit" variant="danger" size="sm">Excluir</x-ui.button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Contato</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">E-mail</dt><dd>{{ $cliente->email ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">Telefone</dt><dd>{{ $cliente->telefone ?? '—' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink-muted">CPF/CNPJ</dt><dd>{{ $cliente->cpf_cnpj ?? '—' }}</dd></div>
            </dl>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Corretor</h2>
            @if ($cliente->corretor)
                <p class="mt-4 font-medium">{{ $cliente->corretor->name }}</p>
                <p class="text-sm text-ink-muted">{{ $cliente->corretor->email }}</p>
            @else
                <p class="mt-4 text-sm text-ink-muted">Nenhum corretor atribuído</p>
            @endif
        </x-ui.card>

        @if ($cliente->endereco)
            <x-ui.card class="lg:col-span-2">
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Endereço</h2>
                <p class="mt-4 text-sm leading-relaxed text-ink-muted">
                    {{ $cliente->endereco['logradouro'] ?? '' }}, {{ $cliente->endereco['numero'] ?? '' }}
                    @if (! empty($cliente->endereco['complemento'])) — {{ $cliente->endereco['complemento'] }} @endif
                    <br>
                    {{ $cliente->endereco['bairro'] ?? '' }} — {{ $cliente->endereco['cidade'] ?? '' }}/{{ $cliente->endereco['uf'] ?? '' }}
                    @if (! empty($cliente->endereco['cep']))<br>CEP {{ $cliente->endereco['cep'] }}@endif
                </p>
            </x-ui.card>
        @endif

        @if ($cliente->observacoes)
            <x-ui.card class="lg:col-span-2">
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Observações</h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-ink-muted">{{ $cliente->observacoes }}</p>
            </x-ui.card>
        @endif
    </div>
</div>
@endsection
