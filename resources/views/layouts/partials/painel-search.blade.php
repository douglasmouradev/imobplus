<div
    class="relative hidden lg:block"
    x-data="globalSearch('{{ route('painel.search') }}')"
    @keydown.window.prevent.ctrl.k="$refs.input.focus()"
    @keydown.window.prevent.meta.k="$refs.input.focus()"
>
    <input
        x-ref="input"
        type="search"
        x-model="query"
        @input.debounce.300ms="search()"
        placeholder="Buscar (Ctrl+K)…"
        class="ui-input w-56 py-1.5 text-sm"
        autocomplete="off"
    >
    <div
        x-show="open && results.length"
        x-cloak
        class="absolute right-0 top-full z-50 mt-2 w-80 overflow-hidden rounded-lg border border-border-subtle bg-white shadow-lg"
    >
        <ul class="max-h-72 overflow-y-auto py-1 text-sm">
            <template x-for="item in results" :key="item.url">
                <li>
                    <a :href="item.url" class="flex items-center gap-2 px-4 py-2 hover:bg-surface" @click="open = false">
                        <span class="text-xs uppercase text-ink-muted" x-text="item.type"></span>
                        <span class="truncate" x-text="item.label"></span>
                    </a>
                </li>
            </template>
        </ul>
    </div>
</div>
