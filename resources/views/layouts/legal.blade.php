<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-surface">
    @include('layouts.partials.skip-link')
    <header class="border-b border-border-subtle bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <x-ui.logo :href="route('home')" size="sm" />
            <a href="{{ route('home') }}" class="text-sm text-ink-muted transition hover:text-ink">← Voltar</a>
        </div>
    </header>

    <main id="main-content" class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-16" tabindex="-1">
        @yield('content')
    </main>

    <footer class="border-t border-border-subtle bg-white px-4 py-8 text-center text-sm text-ink-muted">
        <nav class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
            <a href="{{ route('legal.termos') }}" class="transition hover:text-ink">Termos</a>
            <a href="{{ route('legal.privacidade') }}" class="transition hover:text-ink">Privacidade</a>
            <a href="{{ route('legal.cookies') }}" class="transition hover:text-ink">Cookies</a>
            <a href="{{ route('legal.titular') }}" class="transition hover:text-ink">Direitos do titular</a>
        </nav>
        <p class="mt-4 text-xs">© {{ date('Y') }} {{ config('imobplus.name') }}</p>
    </footer>

    <x-cookie-consent />
    @include('layouts.partials.ai-widget')
</body>
</html>
