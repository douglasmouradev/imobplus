@extends('layouts.painel')

@section('title', 'Adicionar membro')

@section('content')
<div class="mx-auto max-w-md">
    <x-ui.page-header title="Adicionar membro">
        <x-slot:actions>
            <a href="{{ route('painel.equipe.index') }}" class="text-sm text-ink-muted">← Equipe</a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="p-6">
        <form method="POST" action="{{ route('painel.equipe.store') }}" class="space-y-5">
            @csrf
            <x-ui.input name="name" label="Nome" required />
            <x-ui.input name="email" type="email" label="E-mail" required />
            <x-ui.input name="password" type="password" label="Senha" required />
            <x-ui.input name="password_confirmation" type="password" label="Confirmar senha" required />
            <x-ui.select name="role" label="Papel" required>
                <option value="gerente">Gerente</option>
                <option value="corretor">Corretor</option>
            </x-ui.select>
            <x-ui.button type="submit">Adicionar</x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
