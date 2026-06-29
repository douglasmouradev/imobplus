@extends('layouts.admin')

@section('title', 'Planos — Admin')

@section('content')
<div class="mx-auto max-w-5xl">
    <x-ui.page-header title="Planos" description="Configuração de assinaturas e limites por tier." />

    @if ($planos->contains(fn ($p) => blank($p->stripe_price_id)))
        <x-ui.card class="mb-6 border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-medium">Stripe não configurado para todos os planos</p>
            <p class="mt-2 text-amber-800">
                Defina <code class="rounded bg-white/80 px-1">STRIPE_PRICE_STARTER</code>,
                <code class="rounded bg-white/80 px-1">STRIPE_PRICE_PROFISSIONAL</code> e
                <code class="rounded bg-white/80 px-1">STRIPE_PRICE_ENTERPRISE</code> no <code>.env</code>
                com os Price IDs do modo teste do Stripe, depois execute:
            </p>
            <p class="mt-2 font-mono text-xs">php artisan imob:sync-stripe-prices</p>
            <p class="mt-2 text-xs text-amber-700">Em desenvolvimento local o trial funciona sem Stripe; o checkout só exige isso para testar pagamentos.</p>
        </x-ui.card>
    @endif

    <div class="grid gap-6 md:grid-cols-3">
        @foreach ($planos as $plano)
            <x-ui.card @class([
                'flex flex-col p-6',
                'opacity-60' => ! $plano->ativo,
            ])>
                <div class="flex items-start justify-between gap-3">
                    <h2 class="text-xl">{{ $plano->nome }}</h2>
                    @unless ($plano->ativo)
                        <x-ui.badge variant="danger">Inativo</x-ui.badge>
                    @endunless
                </div>
                <p class="mt-2 min-h-12 text-sm text-ink-muted">{{ $plano->descricao }}</p>
                <p class="ui-stat-value mt-6 text-3xl">
                    R$ {{ number_format($plano->preco_mensal, 2, ',', '.') }}
                    <span class="text-sm font-sans text-ink-muted">/mês</span>
                </p>

                <ul class="mt-6 flex-1 space-y-2 text-sm text-ink-muted">
                    <li>{{ $plano->limite_imoveis }} imóveis</li>
                    <li>{{ $plano->limite_usuarios }} usuários</li>
                    <li>{{ $plano->dias_trial }} dias de trial</li>
                    <li>{{ $plano->imobiliarias_count }} imobiliárias neste plano</li>
                </ul>

                <div class="mt-6 border-t border-border-subtle pt-4 text-xs text-ink-muted">
                    @if ($plano->stripe_price_id)
                        <p class="truncate">Stripe: {{ $plano->stripe_price_id }}</p>
                    @else
                        <p class="text-amber-700">Stripe price ID não configurado</p>
                    @endif
                </div>
            </x-ui.card>
        @endforeach
    </div>
</div>
@endsection
