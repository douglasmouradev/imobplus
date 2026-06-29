@extends('layouts.app')

@section('title', 'Página não encontrada')

@section('body')
<div class="ui-auth-shell">
    <div class="w-full max-w-md text-center">
        <p class="text-6xl font-[family-name:var(--font-display)] text-accent">404</p>
        <h1 class="mt-4 text-2xl">Página não encontrada</h1>
        <p class="mt-2 text-sm text-ink-muted">O endereço pode estar incorreto ou o recurso foi removido.</p>
        <div class="ui-action-row mt-8 justify-center">
            <x-ui.button :href="route('home')">Voltar ao início</x-ui.button>
            @auth
                <x-ui.button :href="auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('painel.dashboard')" variant="secondary">Ir ao painel</x-ui.button>
            @endauth
        </div>
    </div>
</div>
@endsection
