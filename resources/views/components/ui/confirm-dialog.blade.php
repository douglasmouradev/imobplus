<div
    id="ui-confirm-dialog"
    class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="ui-confirm-title"
    aria-hidden="true"
>
    <div data-confirm-backdrop class="absolute inset-0 bg-ink/40 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-md rounded-2xl border border-border-subtle bg-white p-6 shadow-elevated">
        <h2 id="ui-confirm-title" class="text-lg font-medium text-ink">Confirmar ação</h2>
        <p data-confirm-message class="mt-3 text-sm leading-relaxed text-ink-muted"></p>
        <div class="mt-6 flex justify-end gap-3">
            <x-ui.button type="button" variant="secondary" size="sm" data-confirm-cancel>Cancelar</x-ui.button>
            <x-ui.button type="button" variant="danger" size="sm" data-confirm-accept>Confirmar</x-ui.button>
        </div>
    </div>
</div>
