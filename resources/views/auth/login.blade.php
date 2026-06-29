@extends('layouts.app')

@section('title', 'Entrar — '.config('imobplus.name'))

@section('body')
<div id="main-content" class="flex min-h-screen items-center justify-center bg-surface px-4 py-12 sm:px-6 sm:py-16" tabindex="-1">
  <div class="w-full max-w-md">
    <div class="mb-10 text-center">
      <x-ui.logo :href="route('home')" size="lg" class="justify-center" />
      <p class="mt-3 text-sm text-ink-muted">Acesse o painel da sua imobiliária</p>
    </div>

    <x-ui.card :padding="true" class="p-8">
      <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        @if ($errors->any())
          <div class="ui-alert-error">{{ $errors->first() }}</div>
        @endif

        @unless(\App\Services\TenantContext::get())
          <x-ui.input
            id="subdominio"
            name="subdominio"
            type="text"
            label="Subdomínio da imobiliária"
            value="{{ old('subdominio') }}"
            placeholder="ex: alpha-imoveis"
            hint="Deixe em branco apenas para acesso administrativo da plataforma."
          />
        @endunless

        <x-ui.input
          id="email"
          name="email"
          type="email"
          label="E-mail"
          value="{{ old('email') }}"
          required
          autofocus
        />

        <x-ui.input
          id="password"
          name="password"
          type="password"
          label="Senha"
          required
        />

        <x-ui.button type="submit" class="w-full">Entrar</x-ui.button>
      </form>
    </x-ui.card>

        <p class="mt-8 text-center text-sm text-ink-muted">
            <a href="{{ route('password.request') }}" class="text-accent hover:underline">Esqueci minha senha</a>
        </p>

        <p class="mt-4 text-center text-sm text-ink-muted">
      Ainda não tem conta?
      <a href="{{ route('onboarding.signup') }}" class="font-medium text-accent hover:underline">Criar imobiliária</a>
    </p>
  </div>
</div>
@endsection
