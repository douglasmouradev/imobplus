@extends('layouts.app')

@section('title', 'Manutenção')

@section('body')
<div class="ui-auth-shell">
    <div class="w-full max-w-md text-center">
        <p class="text-6xl font-[family-name:var(--font-display)] text-ink-muted">503</p>
        <h1 class="mt-4 text-2xl">Em manutenção</h1>
        <p class="mt-2 text-sm text-ink-muted">Estamos aplicando melhorias. Volte em breve.</p>
        <div class="ui-action-row mt-8 justify-center">
            <x-ui.button :href="route('home')">Tentar novamente</x-ui.button>
        </div>
    </div>
</div>
@endsection
