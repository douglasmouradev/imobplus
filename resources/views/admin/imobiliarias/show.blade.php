@extends('layouts.admin')

@section('title', $imobiliaria->nome.' — Admin')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('admin.imobiliarias.index') }}" class="text-sm text-ink-muted hover:text-ink">← Imobiliárias</a>

    <x-ui.page-header
        class="mt-4"
        :title="$imobiliaria->nome"
        :description="$imobiliaria->subdominio.'.'.config('imobplus.domain')"
    >
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.imobiliarias.impersonate', $imobiliaria) }}">
                @csrf
                <x-ui.button type="submit" variant="secondary" size="sm">Acessar como suporte</x-ui.button>
            </form>
            <form
                method="POST"
                action="{{ route('admin.imobiliarias.toggle', $imobiliaria) }}"
                data-confirm="{{ $imobiliaria->ativo ? 'Desativar esta imobiliária?' : 'Reativar esta imobiliária?' }}"
            >
                @csrf
                @method('PATCH')
                <x-ui.button type="submit" :variant="$imobiliaria->ativo ? 'danger' : 'primary'" size="sm">
                    {{ $imobiliaria->ativo ? 'Desativar' : 'Reativar' }}
                </x-ui.button>
            </form>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid gap-6 md:grid-cols-2">
        <x-ui.card class="p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Dados</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">E-mail</dt>
                    <dd>{{ $imobiliaria->email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">Telefone</dt>
                    <dd>{{ $imobiliaria->telefone ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">CNPJ</dt>
                    <dd>{{ $imobiliaria->cnpj ?? '—' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">Cadastro</dt>
                    <dd>{{ $imobiliaria->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card class="p-6">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Assinatura</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">Plano</dt>
                    <dd>{{ $imobiliaria->plano?->nome ?? 'Não definido' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-ink-muted">Stripe</dt>
                    <dd>{{ $assinatura?->stripe_status ?? ($imobiliaria->stripe_id ? 'Cliente criado' : 'Sem cliente') }}</dd>
                </div>
                @if ($imobiliaria->trial_ends_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Trial até</dt>
                        <dd>{{ $imobiliaria->trial_ends_at->format('d/m/Y') }}</dd>
                    </div>
                @endif
                @if ($imobiliaria->plano)
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Valor mensal</dt>
                        <dd>R$ {{ number_format($imobiliaria->plano->preco_mensal, 2, ',', '.') }}</dd>
                    </div>
                @endif
            </dl>
        </x-ui.card>

        <x-ui.card class="p-6 md:col-span-2">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Saúde do tenant</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-4">
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl @if ($health['score'] < 50) text-danger @elseif ($health['score'] < 80) text-amber-600 @else text-accent @endif">{{ $health['score'] }}</p>
                    <p class="text-sm text-ink-muted">Score de saúde</p>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl">{{ $health['leads_sem_resposta'] }}</p>
                    <p class="text-sm text-ink-muted">Leads sem resposta</p>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl">{{ $health['ai_requests_30d'] }}</p>
                    <p class="text-sm text-ink-muted">Requisições IA (30d)</p>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <p class="text-sm font-medium">{{ $health['ultimo_login']?->diffForHumans() ?? 'Nunca' }}</p>
                    <p class="text-sm text-ink-muted">Último login</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card class="p-6 md:col-span-2">
            <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Uso da plataforma</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-3">
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl">{{ $imobiliaria->usuarios_count }}</p>
                    <p class="text-sm text-ink-muted">Usuários</p>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl">{{ $imobiliaria->imoveis_count }}</p>
                    <p class="text-sm text-ink-muted">Imóveis</p>
                </div>
                <div class="rounded-lg bg-surface p-4">
                    <p class="ui-stat-value text-2xl">{{ $imobiliaria->plano?->limite_imoveis ?? '—' }}</p>
                    <p class="text-sm text-ink-muted">Limite de imóveis</p>
                </div>
            </div>
        </x-ui.card>

        @if ($imobiliaria->usuarios->isNotEmpty())
            <x-ui.card class="p-6 md:col-span-2">
                <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Equipe</h2>
                <ul class="mt-4 divide-y divide-border-subtle">
                    @foreach ($imobiliaria->usuarios as $usuario)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <p class="font-medium">{{ $usuario->name }}</p>
                                <p class="text-ink-muted">{{ $usuario->email }}</p>
                            </div>
                            <span class="text-xs text-ink-muted">
                                {{ $usuario->roles->first()?->name ?? 'sem papel' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endif
    </div>
</div>
@endsection
