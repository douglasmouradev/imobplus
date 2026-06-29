@extends('layouts.app')

@section('title', 'Recuperar senha — '.config('imobplus.name'))

@section('body')
<div class="flex min-h-screen items-center justify-center bg-surface px-4 py-12 sm:px-6 sm:py-16">
    <div class="w-full max-w-md">
        <div class="mb-10 text-center">
            <x-ui.logo :href="route('home')" size="lg" class="justify-center" />
            <p class="mt-3 text-sm text-ink-muted">Informe o subdomínio e e-mail da sua imobiliária</p>
        </div>

        <x-ui.card class="p-8">
            @if (session('status'))
                <div class="ui-alert-success mb-5">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf
                @if ($errors->any())
                    <div class="ui-alert-error">{{ $errors->first() }}</div>
                @endif

                <x-ui.input id="subdominio" name="subdominio" label="Subdomínio" value="{{ old('subdominio') }}" placeholder="ex: alpha-imoveis" required />
                <x-ui.input id="email" name="email" type="email" label="E-mail" value="{{ old('email') }}" required />

                <x-ui.button type="submit" class="w-full">Enviar link de recuperação</x-ui.button>
            </form>
        </x-ui.card>

        <p class="mt-8 text-center text-sm text-ink-muted">
            <a href="{{ route('login') }}" class="text-accent hover:underline">Voltar ao login</a>
        </p>
    </div>
</div>
@endsection
