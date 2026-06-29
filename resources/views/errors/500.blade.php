@extends('layouts.app')

@section('title', 'Erro interno')

@section('body')
<div class="ui-auth-shell">
    <div class="w-full max-w-md text-center">
        <p class="text-6xl font-[family-name:var(--font-display)] text-danger">500</p>
        <h1 class="mt-4 text-2xl">Algo deu errado</h1>
        <p class="mt-2 text-sm text-ink-muted">Nossa equipe foi notificada. Tente novamente em alguns instantes.</p>
        <div class="ui-action-row mt-8 justify-center">
            <x-ui.button :href="route('home')">Voltar ao início</x-ui.button>
        </div>
    </div>
</div>
@endsection
