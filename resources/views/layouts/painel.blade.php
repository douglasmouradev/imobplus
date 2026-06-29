<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
    <x-analytics />
    <link rel="manifest" href="{{ route('painel.manifest') }}">
</head>
<body
    data-page-context="painel"
    data-push-enabled
    data-push-key-url="{{ route('painel.push.public-key') }}"
    data-push-subscribe-url="{{ route('painel.push.subscribe') }}"
>
    @include('layouts.partials.skip-link')
    @if (session('impersonator_id'))
        <div class="border-b border-amber-200 bg-amber-50 px-4 py-3 sm:px-6">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 text-sm">
                <p class="text-amber-900">Modo suporte — <strong>{{ auth()->user()->imobiliaria?->nome }}</strong></p>
                <form method="POST" action="{{ route('admin.impersonate.stop') }}">
                    @csrf
                    <x-ui.button type="submit" variant="ghost" size="sm" class="font-medium text-amber-900 underline">Voltar ao admin</x-ui.button>
                </form>
            </div>
        </div>
    @endif

    <div class="flex min-h-screen" data-app-shell data-menu-id="painel-mobile-menu">
        <aside
            data-desktop-sidebar
            class="hidden w-64 shrink-0 flex-col bg-sidebar text-white transition-all duration-300 lg:flex lg:w-64"
        >
            <div data-desktop-sidebar-inner class="flex min-w-64 flex-col">
                @include('layouts.partials.painel-sidebar')
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="ui-app-header">
                <div class="flex items-center gap-4">
                    <x-ui.hamburger-button
                        data-mobile-menu-toggle
                        aria-expanded="false"
                    />
                    <div class="flex min-w-0 flex-1 items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-8 w-8 shrink-0 rounded-md object-cover lg:hidden" width="32" height="32">
                        <div class="min-w-0">
                            <p class="truncate text-xs uppercase tracking-widest text-ink-muted lg:hidden">{{ auth()->user()->imobiliaria?->nome }}</p>
                            <p class="truncate font-[family-name:var(--font-display)] text-lg">{{ config('imobplus.name') }}</p>
                        </div>
                    </div>
                    @include('layouts.partials.painel-search')
                    <p class="hidden shrink-0 truncate text-sm text-ink-muted lg:block">{{ auth()->user()->name }}</p>
                </div>
            </header>

            <main id="main-content" class="ui-main" tabindex="-1">
                @include('layouts.partials.flash')
                @if (auth()->user()->isTenantUser() && auth()->user()->hasAnyRole(['dono', 'gerente']) && ! auth()->user()->two_factor_confirmed_at)
                    <div class="ui-alert-error mb-6">
                        <p class="text-sm">
                            <strong>Recomendado:</strong> ative a autenticação em dois fatores para proteger dados de clientes e leads.
                            <a href="{{ route('painel.perfil.2fa') }}" class="font-medium underline">Configurar 2FA</a>
                        </p>
                    </div>
                @endif
                <div id="push-permission-banner" class="ui-alert mb-6 hidden border-accent/20 bg-accent/5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-ink">Ative notificações para receber alertas de novos leads.</p>
                        <button type="button" data-push-enable class="rounded-lg bg-accent px-3 py-1.5 text-sm font-medium text-white">Ativar</button>
                    </div>
                </div>
                @yield('content')
            </main>
        </div>
    </div>

    <x-mobile-menu-overlay id="painel-mobile-menu">
        <div class="flex items-center justify-between px-4 pt-4">
            <p class="text-xs uppercase tracking-widest text-white/50">Menu</p>
            <x-ui.hamburger-button
                class="ui-hamburger-dark ui-hamburger-active"
                label="Fechar menu"
                data-mobile-menu-close
            />
        </div>
        @include('layouts.partials.painel-sidebar', ['closeOnNavigate' => true])
    </x-mobile-menu-overlay>

    <x-cookie-consent />
    <x-ui.confirm-dialog />
    @include('layouts.partials.ai-widget')
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register(@json(route('painel.sw')), { scope: '/painel/' }).catch(() => {});
        }
    </script>
</body>
</html>
