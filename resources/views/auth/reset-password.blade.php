@extends('layouts.app')

@section('title', 'Nova senha — '.config('imobplus.name'))

@section('body')
<div class="flex min-h-screen items-center justify-center bg-surface px-4 py-12 sm:px-6 sm:py-16">
    <div class="w-full max-w-md">
        <div class="mb-10 text-center">
            <x-ui.logo :href="route('home')" size="lg" class="justify-center" />
            <p class="mt-3 text-sm text-ink-muted">Escolha uma nova senha para sua conta</p>
        </div>

        <x-ui.card class="p-8">
            <h1 class="text-xl font-medium">Definir nova senha</h1>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
                <input type="hidden" name="imobiliaria_id" value="{{ old('imobiliaria_id', $request->imobiliaria_id) }}">

                @if ($errors->any())
                    <div class="ui-alert-error">{{ $errors->first() }}</div>
                @endif

                <x-ui.input id="password" name="password" type="password" label="Nova senha" required autofocus />
                <x-ui.input id="password_confirmation" name="password_confirmation" type="password" label="Confirmar senha" required />

                <x-ui.button type="submit" class="w-full">Salvar senha</x-ui.button>
            </form>
        </x-ui.card>

        <p class="mt-8 text-center text-sm text-ink-muted">
            <a href="{{ route('login') }}" class="text-accent hover:underline">Voltar ao login</a>
        </p>
    </div>
</div>
@endsection
