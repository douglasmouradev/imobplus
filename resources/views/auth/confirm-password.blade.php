@extends('layouts.app')

@section('title', 'Confirmar senha')

@section('body')
<div class="flex min-h-screen items-center justify-center bg-surface px-4 py-12">
    <div class="w-full max-w-md">
        <x-ui.card class="p-8">
            <h1 class="text-xl">Confirmar senha</h1>
            <p class="mt-2 text-sm text-ink-muted">Por segurança, confirme sua senha para continuar.</p>
            <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-6 space-y-4">
                @csrf
                <x-ui.input name="password" type="password" label="Senha" required autofocus />
                <x-ui.button type="submit" class="w-full">Confirmar</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection
