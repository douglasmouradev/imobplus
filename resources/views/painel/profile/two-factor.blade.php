@extends('layouts.painel')

@section('title', 'Configurar 2FA')

@section('content')
<div class="mx-auto max-w-lg">
    <x-ui.page-header title="Autenticação em dois fatores">
        <x-slot:actions>
            <a href="{{ route('painel.perfil') }}" class="text-sm text-ink-muted hover:text-ink">← Perfil</a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card class="space-y-6">
        @if (! $user->two_factor_secret)
            <div>
                <p class="text-sm text-ink-muted">
                    Proteja sua conta com um código do aplicativo autenticador (Google Authenticator, Authy, Microsoft Authenticator, etc.).
                </p>
                <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-6">
                    @csrf
                    <x-ui.button type="submit" size="sm">Gerar QR Code</x-ui.button>
                </form>
            </div>
        @elseif (! $user->two_factor_confirmed_at)
            <div>
                <p class="text-sm text-ink-muted">
                    Escaneie o QR Code abaixo com seu aplicativo autenticador e informe o código de 6 dígitos para concluir a ativação.
                </p>

                @if ($qrSvg)
                    <div class="mt-6 flex justify-center rounded-lg border border-border-subtle bg-white p-4">
                        {!! $qrSvg !!}
                    </div>
                @endif

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-6 space-y-4">
                    @csrf
                    <x-ui.input name="code" label="Código de verificação" inputmode="numeric" autocomplete="one-time-code" required />
                    <x-ui.button type="submit" size="sm">Confirmar e ativar</x-ui.button>
                </form>
            </div>
        @else
            <div>
                <p class="text-sm text-ink-muted">A autenticação em dois fatores está ativa na sua conta.</p>
                <x-ui.button :href="route('painel.perfil')" class="mt-6" size="sm">Voltar ao perfil</x-ui.button>
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
