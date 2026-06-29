@extends('layouts.painel')

@section('title', 'Visão geral — '.config('imobplus.name'))

@section('content')
@php use App\Support\Money; @endphp
<div class="mx-auto max-w-7xl">
    <x-ui.page-header
        title="Visão geral"
        :description="auth()->user()->imobiliaria?->nome"
    />

    @if (! empty($onboarding) && $onboardingProgress < 100)
        <x-ui.card class="mb-6 p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Primeiros passos</h2>
                    <p class="mt-1 text-sm text-ink-muted">{{ $onboardingProgress }}% concluído</p>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" data-onboarding-tour-start class="text-sm font-medium text-accent hover:underline">
                        Tour guiado
                    </button>
                    <div class="h-2 w-32 overflow-hidden rounded-full bg-surface">
                        <div class="h-full rounded-full bg-accent" style="width: {{ $onboardingProgress }}%"></div>
                    </div>
                </div>
            </div>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($onboarding as $item)
                    <li class="flex items-center gap-2">
                        @if ($item['done'])
                            <span class="text-success">✓</span>
                        @else
                            <span class="text-ink-faint">○</span>
                        @endif
                        @if (! $item['done'] && $item['url'])
                            <a href="{{ $item['url'] }}" class="text-accent hover:underline">{{ $item['label'] }}</a>
                        @else
                            <span @class(['text-ink-muted' => $item['done']])>{{ $item['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    @if (! empty($alertasPlano))
        <div class="mb-6 space-y-3">
            @foreach ($alertasPlano as $alerta)
                @if ($alerta['percentual'] >= 80)
                    <div @class([
                        'ui-card flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between',
                        'border-amber-200 bg-amber-50' => $alerta['percentual'] < 100,
                        'border-danger/30 bg-red-50' => $alerta['percentual'] >= 100,
                    ])>
                        <div>
                            <p class="text-sm font-medium">
                                @if ($alerta['tipo'] === 'imoveis')
                                    Limite de imóveis do plano
                                @else
                                    Limite de usuários do plano
                                @endif
                            </p>
                            <p class="mt-1 text-sm text-ink-muted">
                                {{ $alerta['usado'] }} / {{ $alerta['limite'] }} utilizados ({{ $alerta['percentual'] }}%)
                            </p>
                        </div>
                        @can('billing.gerenciar')
                            <x-ui.button :href="route('billing.index')" variant="secondary" size="sm">Ver planos</x-ui.button>
                        @endcan
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.card>
            <p class="text-sm text-ink-muted">Imóveis disponíveis</p>
            <p class="ui-stat-value mt-2">{{ $imoveisAtivos }}</p>
            <p class="mt-1 text-xs text-ink-muted">{{ $imoveisTotal }} no total</p>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Clientes</p>
            <p class="ui-stat-value mt-2">{{ $clientesTotal }}</p>
            <a href="{{ route('painel.clientes.index') }}" class="mt-1 inline-block text-xs font-medium text-accent hover:underline">Ver carteira</a>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Leads em aberto</p>
            <p class="ui-stat-value mt-2">{{ $leadsAbertos }}</p>
            <a href="{{ route('painel.leads.index') }}" class="mt-1 inline-block text-xs font-medium text-accent hover:underline">Ver pipeline</a>
        </x-ui.card>
        <x-ui.card>
            <p class="text-sm text-ink-muted">Ações rápidas</p>
            <div class="mt-4 flex flex-col gap-2 text-sm">
                @can('create', App\Models\Imovel::class)
                    <a href="{{ route('painel.imoveis.create') }}" class="font-medium text-accent hover:underline">Cadastrar imóvel</a>
                @endcan
                @can('create', App\Models\Cliente::class)
                    <a href="{{ route('painel.clientes.create') }}" class="font-medium text-accent hover:underline">Cadastrar cliente</a>
                @endcan
                <a href="{{ route('painel.leads.index') }}" class="font-medium text-accent hover:underline">Ver leads</a>
                @can('create', App\Models\Lead::class)
                    <a href="{{ route('painel.leads.create') }}" class="font-medium text-accent hover:underline">Novo lead</a>
                @endcan
            </div>
        </x-ui.card>
    </div>

    @if ($funilLeads->sum() > 0)
        <section class="mt-10">
            <h2 class="mb-4 text-lg">Funil de leads</h2>
            <x-ui.card class="space-y-4 p-6">
                @foreach ($estagios as $estagio)
                    @php $total = $funilLeads[$estagio->value] ?? 0; @endphp
                    @if ($total > 0)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <span>{{ $estagio->label() }}</span>
                                <span class="text-ink-muted">{{ $total }}</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-surface">
                                <div class="h-full rounded-full bg-accent" style="width: {{ round(($total / $maxFunil) * 100) }}%"></div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </x-ui.card>
        </section>
    @endif

    @if ($leadsPorOrigem->isNotEmpty() || $imoveisPorStatus->isNotEmpty())
        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            @if ($leadsPorOrigem->isNotEmpty())
                <x-ui.card class="p-6">
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Leads por origem</h2>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($leadsPorOrigem as $origem => $total)
                            <li class="flex justify-between"><span>{{ ucfirst((string) $origem) }}</span><span class="font-medium">{{ $total }}</span></li>
                        @endforeach
                    </ul>
                </x-ui.card>
            @endif
            @if ($imoveisPorStatus->isNotEmpty())
                <x-ui.card class="p-6">
                    <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Imóveis por status</h2>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($imoveisPorStatus as $status => $total)
                            <li class="flex justify-between"><span>{{ ucfirst((string) $status) }}</span><span class="font-medium">{{ $total }}</span></li>
                        @endforeach
                    </ul>
                </x-ui.card>
            @endif
        </div>
    @endif

    @if ($recentes->isNotEmpty())
        <section class="mt-10">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg">Imóveis recentes</h2>
                <a href="{{ route('painel.imoveis.index') }}" class="text-sm font-medium text-accent hover:underline">Ver todos</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($recentes as $imovel)
                    @php
                        $capa = $imovel->fotos->firstWhere('capa', true) ?? $imovel->fotos->first();
                    @endphp
                    <a href="{{ route('painel.imoveis.show', $imovel) }}" class="group ui-card ui-card-hover overflow-hidden p-0">
                        <div class="ui-property-card-image">
                            @if ($capa)
                                <img src="{{ $capa->url() }}" alt="{{ $imovel->titulo }}" loading="lazy">
                            @else
                                <div class="ui-property-placeholder">
                                    <svg class="h-8 w-8 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <x-ui.badge variant="accent">{{ $imovel->finalidade->label() }}</x-ui.badge>
                            <p class="mt-2 font-medium line-clamp-2">{{ $imovel->titulo }}</p>
                            <p class="ui-stat-value mt-2 text-xl">{{ Money::format($imovel->valor) }}</p>
                            @if ($imovel->corretor)
                                <p class="mt-2 text-xs text-ink-muted">{{ $imovel->corretor->name }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
