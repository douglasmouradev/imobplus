<div
    id="cookie-consent-banner"
    class="fixed inset-x-0 bottom-0 z-50 hidden border-t border-border-subtle bg-white p-4 sm:p-5"
    role="dialog"
    aria-label="Aviso de cookies"
    style="padding-bottom: max(1rem, env(safe-area-inset-bottom)); box-shadow: var(--shadow-elevated);"
>
    <div class="mx-auto flex max-w-6xl flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-ink-muted">
            Utilizamos cookies essenciais para login e segurança.
            Saiba mais em
            <a href="{{ route('legal.cookies') }}" class="font-medium text-accent hover:underline">Política de Cookies</a>
            e
            <a href="{{ route('legal.privacidade') }}" class="font-medium text-accent hover:underline">Privacidade</a>.
        </p>
        <div class="flex shrink-0 gap-3">
            <x-ui.button type="button" data-cookie-consent-accept size="sm">Aceitar</x-ui.button>
        </div>
    </div>
</div>
