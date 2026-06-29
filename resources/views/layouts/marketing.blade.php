<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-surface">
    @include('layouts.partials.skip-link')
    <div data-app-shell data-menu-id="marketing-mobile-menu" data-menu-breakpoint="md">
        <header class="ui-landing-header" data-landing-header>
            <div class="ui-landing-container flex items-center justify-between gap-4 py-4">
                <x-ui.logo :href="route('home')" size="sm" />

                <nav class="hidden items-center gap-8 text-sm md:flex">
                    <a href="#recursos" data-landing-nav class="text-ink-muted transition hover:text-ink">Recursos</a>
                    <a href="#como-funciona" data-landing-nav class="text-ink-muted transition hover:text-ink">Como funciona</a>
                    <a href="#planos" data-landing-nav class="text-ink-muted transition hover:text-ink">Planos</a>
                    <a href="#faq" data-landing-nav class="text-ink-muted transition hover:text-ink">FAQ</a>
                </nav>

                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <x-ui.button
                            :href="auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('painel.dashboard')"
                            size="sm"
                        >
                            Painel
                        </x-ui.button>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-ink-muted transition hover:text-ink">Entrar</a>
                        <x-ui.button :href="route('onboarding.signup')" size="sm">Começar trial</x-ui.button>
                    @endauth
                </div>

                <x-ui.hamburger-button class="md:hidden" data-mobile-menu-toggle aria-expanded="false" />
            </div>
        </header>

        <main id="main-content" tabindex="-1">
            @yield('content')
        </main>

        <footer class="border-t border-border-subtle bg-white">
            <div class="ui-landing-container py-12">
                <div class="flex flex-col gap-8 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <x-ui.logo :href="route('home')" size="sm" />
                        <p class="mt-4 max-w-xs text-sm text-ink-muted">
                            Plataforma SaaS para imobiliárias que buscam gestão moderna, CRM e presença digital.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3">
                        <div>
                            <p class="font-medium">Produto</p>
                            <ul class="mt-3 space-y-2 text-ink-muted">
                                <li><a href="#recursos" class="transition hover:text-ink">Recursos</a></li>
                                <li><a href="#planos" class="transition hover:text-ink">Planos</a></li>
                                <li><a href="#faq" class="transition hover:text-ink">FAQ</a></li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-medium">Conta</p>
                            <ul class="mt-3 space-y-2 text-ink-muted">
                                <li><a href="{{ route('login') }}" class="transition hover:text-ink">Entrar</a></li>
                                <li><a href="{{ route('onboarding.signup') }}" class="transition hover:text-ink">Criar conta</a></li>
                            </ul>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <p class="font-medium">Legal</p>
                            <ul class="mt-3 space-y-2 text-ink-muted">
                                <li><a href="{{ route('legal.termos') }}" class="transition hover:text-ink">Termos de uso</a></li>
                                <li><a href="{{ route('legal.privacidade') }}" class="transition hover:text-ink">Privacidade</a></li>
                                <li><a href="{{ route('legal.cookies') }}" class="transition hover:text-ink">Cookies</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <p class="mt-10 border-t border-border-subtle pt-8 text-center text-xs text-ink-muted">
                    © {{ date('Y') }} {{ config('imobplus.name') }}. Todos os direitos reservados.
                </p>
            </div>
        </footer>
    </div>

    <x-mobile-menu-overlay id="marketing-mobile-menu" side="right">
        <div class="mb-6 flex items-center justify-between">
            <p class="text-xs uppercase tracking-widest text-ink-muted">Menu</p>
            <x-ui.hamburger-button class="ui-hamburger-active" label="Fechar menu" data-mobile-menu-close />
        </div>
        <nav class="flex flex-col gap-1">
            <a href="#recursos" class="rounded-lg px-3 py-3 font-medium transition hover:bg-surface" data-mobile-menu-close>Recursos</a>
            <a href="#como-funciona" class="rounded-lg px-3 py-3 font-medium transition hover:bg-surface" data-mobile-menu-close>Como funciona</a>
            <a href="#planos" class="rounded-lg px-3 py-3 font-medium transition hover:bg-surface" data-mobile-menu-close>Planos</a>
            <a href="#faq" class="rounded-lg px-3 py-3 font-medium transition hover:bg-surface" data-mobile-menu-close>FAQ</a>
            <hr class="my-3 border-border-subtle">
            @auth
                <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('painel.dashboard') }}" class="rounded-lg px-3 py-3 font-medium text-accent" data-mobile-menu-close>Painel</a>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-3 font-medium transition hover:bg-surface" data-mobile-menu-close>Entrar</a>
                <a href="{{ route('onboarding.signup') }}" class="rounded-lg px-3 py-3 font-medium text-accent" data-mobile-menu-close>Começar trial</a>
            @endauth
        </nav>
    </x-mobile-menu-overlay>

    <x-cookie-consent />
    <x-ui.confirm-dialog />
    @include('layouts.partials.ai-widget')
</body>
</html>
