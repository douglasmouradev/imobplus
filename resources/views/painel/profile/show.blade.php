@extends('layouts.painel')

@section('title', 'Meu perfil')

@section('content')
<div class="mx-auto max-w-2xl">
    <x-ui.page-header title="Meu perfil" description="Dados da conta e segurança." />

    <x-ui.card class="mb-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Informações pessoais</h2>
        <form method="POST" action="{{ route('user-profile-information.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <x-ui.input name="name" label="Nome" :value="old('name', $user->name)" required />
            <x-ui.input name="email" type="email" label="E-mail" :value="old('email', $user->email)" required />
            <x-ui.button type="submit" size="sm">Salvar dados</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card class="mb-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Alterar senha</h2>
        <form method="POST" action="{{ route('user-password.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <x-ui.input name="current_password" type="password" label="Senha atual" required autocomplete="current-password" />
            <x-ui.input name="password" type="password" label="Nova senha" required autocomplete="new-password" />
            <x-ui.input name="password_confirmation" type="password" label="Confirmar nova senha" required autocomplete="new-password" />
            <x-ui.button type="submit" size="sm" variant="secondary">Atualizar senha</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card class="mb-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Notificações por e-mail</h2>
        <p class="mt-2 text-sm text-ink-muted">Escolha quais alertas deseja receber na sua caixa de entrada.</p>
        <form method="POST" action="{{ route('painel.perfil.notificacoes') }}" class="mt-6 space-y-3">
            @csrf
            @method('PUT')
            @foreach ($notificationLabels as $key => $label)
                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="{{ $key }}" value="1"
                           @checked(\App\Support\NotificationPreferences::wants($user, $key))
                           class="rounded border-border text-accent focus:ring-accent">
                    {{ $label }}
                </label>
            @endforeach
            <x-ui.button type="submit" size="sm" class="mt-4">Salvar preferências</x-ui.button>
        </form>
    </x-ui.card>

    <x-ui.card>
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Autenticação em dois fatores</h2>
        @if ($twoFactorEnabled)
            <p class="mt-4 text-sm text-ink-muted">A autenticação em dois fatores está <strong class="text-ink">ativa</strong> na sua conta.</p>
            <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-6">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger" size="sm">Desativar 2FA</x-ui.button>
            </form>
        @else
            <p class="mt-4 text-sm text-ink-muted">Adicione uma camada extra de segurança exigindo um código do aplicativo autenticador no login.</p>
            <div class="ui-action-row mt-6">
                <x-ui.button :href="route('painel.perfil.2fa')" size="sm">
                    Configurar 2FA
                </x-ui.button>
            </div>
        @endif
    </x-ui.card>

    <x-ui.card class="mt-6">
        <h2 class="text-sm font-medium uppercase tracking-wider text-ink-muted">Privacidade e dados (LGPD)</h2>
        <p class="mt-4 text-sm text-ink-muted">
            Exporte uma cópia dos seus dados ou solicite a exclusão da sua conta.
            Consulte a <a href="{{ route('legal.privacidade') }}" target="_blank" class="text-accent hover:underline">Política de Privacidade</a>.
        </p>

        @if ($user->terms_accepted_at)
            <p class="mt-3 text-xs text-ink-muted">
                Termos aceitos em {{ $user->terms_accepted_at->format('d/m/Y H:i') }}
                (versão {{ $user->privacy_version ?? '—' }}).
            </p>
        @endif

        <div class="ui-action-row mt-6">
            <x-ui.button :href="route('painel.privacidade.export')" variant="secondary" size="sm">
                Exportar meus dados
            </x-ui.button>
            @if ($user->hasRole('dono'))
                <x-ui.button :href="route('painel.privacidade.export-organizacao')" variant="secondary" size="sm">
                    Exportar dados da imobiliária
                </x-ui.button>
            @endif
        </div>

        <form method="POST" action="{{ route('painel.privacidade.destroy') }}" class="mt-8 space-y-4 border-t border-border-subtle pt-6"
            data-confirm="Tem certeza? Esta ação é irreversível.">
            @csrf
            @method('DELETE')
            @if ($user->hasRole('dono') && $hasOtherUsers)
                <div class="rounded-lg bg-danger-soft px-4 py-3 text-sm text-danger">
                    Como dono da imobiliária, a exclusão desativará a organização e afetará todos os usuários vinculados.
                </div>
                <label class="flex items-start gap-3 text-sm text-ink-muted">
                    <input type="checkbox" name="confirm_organization" value="1" class="mt-1 rounded border-border">
                    <span>Confirmo a exclusão da minha conta e desativação da imobiliária.</span>
                </label>
            @endif
            <x-ui.input name="password" type="password" label="Senha para confirmar exclusão" required autocomplete="current-password" />
            <x-ui.button type="submit" variant="danger" size="sm">Excluir minha conta</x-ui.button>
        </form>
    </x-ui.card>
</div>
@endsection
