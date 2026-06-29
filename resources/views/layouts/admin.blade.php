<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
</head>
<body>
    @include('layouts.partials.skip-link')
    <div class="flex min-h-screen" data-app-shell data-menu-id="admin-mobile-menu">
        <aside
            data-desktop-sidebar
            class="hidden w-64 shrink-0 flex-col bg-sidebar text-white transition-all duration-300 lg:flex lg:w-64"
        >
            <div data-desktop-sidebar-inner class="flex min-w-64 flex-col">
                @include('layouts.partials.admin-sidebar')
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="ui-app-header">
                <div class="flex items-center gap-4">
                    <x-ui.hamburger-button
                        data-mobile-menu-toggle
                        aria-expanded="false"
                    />
                    <p class="font-[family-name:var(--font-display)] text-lg">{{ config('imobplus.name') }}</p>
                </div>
            </header>

            <main id="main-content" class="ui-main" tabindex="-1">
                @include('layouts.partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <x-mobile-menu-overlay id="admin-mobile-menu">
        <div class="flex items-center justify-between px-4 pt-4">
            <p class="text-xs uppercase tracking-widest text-white/50">Menu</p>
            <x-ui.hamburger-button
                class="ui-hamburger-dark ui-hamburger-active"
                label="Fechar menu"
                data-mobile-menu-close
            />
        </div>
        @include('layouts.partials.admin-sidebar', ['closeOnNavigate' => true])
    </x-mobile-menu-overlay>

    <x-ui.confirm-dialog />
    @include('layouts.partials.ai-widget')
</body>
</html>
