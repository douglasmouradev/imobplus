<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
    <link rel="manifest" href="{{ route('site.manifest', $imobiliaria->subdominio) }}">
    <x-analytics />
    @php
        $corPrimaria = \App\Support\TenantBranding::primaryColor($imobiliaria);
    @endphp
    @if ($corPrimaria)
        <style>:root { --color-accent: {{ $corPrimaria }}; --color-accent-soft: {{ $corPrimaria }}1a; }</style>
    @endif
</head>
<body class="bg-surface">
    @include('layouts.partials.skip-link')
    <div data-app-shell data-menu-id="site-mobile-menu" data-menu-breakpoint="md">
        <header class="ui-site-header">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
                <a href="{{ route('site.home', $imobiliaria->subdominio) }}" class="flex min-w-0 items-center gap-3 truncate font-[family-name:var(--font-display)] text-lg text-ink sm:text-xl">
                    @if (\App\Support\TenantBranding::hasLogo($imobiliaria))
                        <img src="{{ route('site.logo', $imobiliaria->subdominio) }}" alt="{{ $imobiliaria->nome }}" class="h-9 w-auto max-w-[120px] object-contain">
                    @endif
                    <span class="truncate">{{ $imobiliaria->nome }}</span>
                </a>
                <nav class="hidden items-center gap-6 text-sm md:flex">
                    <a href="{{ route('site.imoveis', $imobiliaria->subdominio) }}" class="text-ink-muted transition hover:text-ink">Imóveis</a>
                    <a href="{{ route('site.sobre', $imobiliaria->subdominio) }}" class="text-ink-muted transition hover:text-ink">Sobre</a>
                    <a href="{{ route('site.compare', $imobiliaria->subdominio) }}" class="text-ink-muted transition hover:text-ink">Comparar</a>
                    <a href="{{ route('site.contato', $imobiliaria->subdominio) }}" class="text-ink-muted transition hover:text-ink">Contato</a>
                </nav>
                <x-ui.hamburger-button
                    class="md:hidden"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                />
            </div>
        </header>

        <main id="main-content" class="ui-site-main" tabindex="-1">
            @include('layouts.partials.flash')
            @yield('content')
        </main>

        <footer class="border-t border-border-subtle px-4 py-8 text-center text-sm text-ink-muted">
            <p>{{ $imobiliaria->nome }} · Powered by {{ config('imobplus.name') }}</p>
            <nav class="mt-3 flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs">
                <a href="{{ route('legal.privacidade') }}" class="transition hover:text-ink">Privacidade</a>
                <a href="{{ route('legal.titular') }}" class="transition hover:text-ink">Direitos do titular</a>
            </nav>
        </footer>
    </div>

    <x-mobile-menu-overlay id="site-mobile-menu" side="right">
        <div class="mb-6 flex items-center justify-between">
            <p class="text-xs uppercase tracking-widest text-ink-muted">Menu</p>
            <x-ui.hamburger-button
                class="ui-hamburger-active"
                label="Fechar menu"
                data-mobile-menu-close
            />
        </div>
        <div class="flex flex-col gap-1">
            <a
                href="{{ route('site.home', $imobiliaria->subdominio) }}"
                class="rounded-lg px-3 py-3 text-base font-medium text-ink transition hover:bg-surface"
                data-mobile-menu-close
            >Início</a>
            <a
                href="{{ route('site.imoveis', $imobiliaria->subdominio) }}"
                class="rounded-lg px-3 py-3 text-base font-medium text-ink transition hover:bg-surface"
                data-mobile-menu-close
            >Imóveis</a>
            <a
                href="{{ route('site.contato', $imobiliaria->subdominio) }}"
                class="rounded-lg px-3 py-3 text-base font-medium text-ink transition hover:bg-surface"
                data-mobile-menu-close
            >Contato</a>
        </div>
    </x-mobile-menu-overlay>

    <x-cookie-consent />
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register(@json(route('site.sw', $imobiliaria->subdominio)), { scope: '/' }).catch(() => {});
        }
    </script>
    @include('layouts.partials.ai-widget')
</body>
</html>
