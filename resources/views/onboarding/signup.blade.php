@extends('layouts.app')

@section('title', 'Cadastro — '.config('imobplus.name'))

@section('body')
<div class="ui-auth-shell">
    <div class="w-full max-w-lg">
        <div class="mb-10 text-center">
            <x-ui.logo :href="route('home')" size="lg" class="justify-center" />
            <h1 class="mt-6 text-2xl">Comece seu trial gratuito</h1>
            <p class="mt-2 text-sm text-ink-muted">Configure sua imobiliária em poucos minutos.</p>
        </div>

        <x-ui.card class="p-8">
            @if ($planoPreferido)
                <div class="ui-alert-success mb-5 text-sm">
                    Plano selecionado: <strong>{{ $planoPreferido->nome }}</strong> — R$ {{ number_format($planoPreferido->preco_mensal, 0, ',', '.') }}/mês
                </div>
            @endif
            <form method="POST" action="{{ route('onboarding.signup.store') }}" class="space-y-5">
                @csrf
                @if ($planoPreferido)
                    <input type="hidden" name="plano" value="{{ $planoPreferido->slug }}">
                @endif

                @if ($errors->any())
                    <div class="ui-alert-error">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <x-ui.input name="nome_imobiliaria" label="Nome da imobiliária" value="{{ old('nome_imobiliaria') }}" required />

                <div>
                    <label class="ui-label" for="subdominio">Subdomínio</label>
                    <div class="flex overflow-hidden rounded-lg border border-border bg-white focus-within:border-accent/40 focus-within:ring-2 focus-within:ring-accent/10">
                        <input id="subdominio" name="subdominio" value="{{ old('subdominio') }}" required
                            class="ui-input flex-1 border-0 shadow-none focus:ring-0" placeholder="alpha-imoveis">
                        <span class="flex items-center border-l border-border bg-surface px-3 text-sm text-ink-muted">.{{ config('imobplus.domain') }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-ui.input name="nome" label="Seu nome" value="{{ old('nome') }}" required />
                    <x-ui.input name="telefone" label="Telefone" value="{{ old('telefone') }}" />
                </div>

                <x-ui.input name="email" type="email" label="E-mail" value="{{ old('email') }}" required />

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-ui.input name="password" type="password" label="Senha" required />
                    <x-ui.input name="password_confirmation" type="password" label="Confirmar senha" required />
                </div>

                <label class="flex items-start gap-3 text-sm text-ink-muted">
                    <input type="checkbox" name="accept_terms" value="1" required class="mt-1 rounded border-border" @checked(old('accept_terms'))>
                    <span>
                        Li e aceito os
                        <a href="{{ route('legal.termos') }}" target="_blank" class="text-accent hover:underline">Termos de Uso</a>
                        e a
                        <a href="{{ route('legal.privacidade') }}" target="_blank" class="text-accent hover:underline">Política de Privacidade</a>.
                    </span>
                </label>

                <x-captcha.turnstile />

                <x-ui.button type="submit" class="w-full">Criar conta</x-ui.button>
            </form>
        </x-ui.card>

        <p class="mt-8 text-center text-sm text-ink-muted">
            Já tem conta?
            <a href="{{ route('login') }}" class="font-medium text-accent hover:underline">Entrar</a>
        </p>
    </div>
</div>
@endsection
