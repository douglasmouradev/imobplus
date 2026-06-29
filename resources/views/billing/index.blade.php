@extends('layouts.app')

@section('title', 'Planos — '.config('imobplus.name'))

@section('body')
<div class="min-h-screen bg-surface px-4 py-12 sm:px-6">
    <div class="mx-auto max-w-5xl">
        <div class="mb-10 text-center">
            <x-ui.logo :href="route('home')" size="md" class="justify-center" />
            <h1 class="mt-6 text-3xl">Escolha seu plano</h1>
            <p class="mt-2 text-ink-muted">Pagamento seguro via Stripe. Cancele quando quiser.</p>
        </div>

        @include('layouts.partials.flash')

        @if ($assinatura && $assinatura->valid())
            <x-ui.card class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-ink-muted">Assinatura ativa</p>
                    <p class="mt-1 font-medium">{{ strtoupper($assinatura->stripe_status) }}</p>
                </div>
                <x-ui.button :href="route('billing.portal')" variant="secondary" size="sm">Gerenciar no Stripe</x-ui.button>
            </x-ui.card>
        @endif

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($planos as $plano)
                <x-ui.card @class([
                    'flex flex-col p-8',
                    'ring-2 ring-accent/40' => $plano->slug === ($planoDestaque ?: 'profissional'),
                ])>
                    @if ($plano->slug === ($planoDestaque ?: 'profissional'))
                        <x-ui.badge variant="accent" class="mb-4 self-start">Recomendado</x-ui.badge>
                    @endif
                    <h2 class="text-xl">{{ $plano->nome }}</h2>
                    <p class="mt-2 min-h-12 text-sm text-ink-muted">{{ $plano->descricao }}</p>
                    <p class="ui-stat-value mt-6 text-3xl">
                        R$ {{ number_format($plano->preco_mensal, 0, ',', '.') }}
                        <span class="text-base font-sans font-normal text-ink-muted">/mês</span>
                    </p>
                    <ul class="mt-6 flex-1 space-y-2 text-sm text-ink-muted">
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ $plano->limite_imoveis }} imóveis ativos
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ $plano->limite_usuarios }} usuários
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ $plano->dias_trial }} dias de trial
                        </li>
                    </ul>

                    @if ($plano->stripe_price_id)
                        <form method="POST" action="{{ route('billing.checkout', $plano) }}" class="mt-8">
                            @csrf
                            <x-ui.button type="submit" class="w-full" :variant="$plano->slug === 'profissional' ? 'primary' : 'secondary'">
                                Assinar {{ $plano->nome }}
                            </x-ui.button>
                        </form>
                    @else
                        <p class="mt-8 text-xs text-amber-700">Configure STRIPE_PRICE_{{ strtoupper($plano->slug) }} no .env</p>
                    @endif
                </x-ui.card>
            @endforeach
        </div>

        <p class="mt-10 text-center text-xs text-ink-muted">
            Ao assinar, você concorda com os
            <a href="{{ route('legal.termos') }}" class="text-accent hover:underline">Termos de Uso</a>.
        </p>
    </div>
</div>
@endsection
