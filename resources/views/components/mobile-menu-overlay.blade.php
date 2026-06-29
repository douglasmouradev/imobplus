@props([
    'id',
    'side' => 'left',
])

<div
    id="{{ $id }}"
    data-mobile-menu-root
    class="fixed inset-0 z-[9999] hidden {{ $side === 'right' ? 'md:hidden' : 'lg:hidden' }}"
    aria-hidden="true"
>
    <button
        type="button"
        data-mobile-menu-backdrop
        class="absolute inset-0 h-full w-full cursor-default border-0 bg-ink/50 p-0"
        aria-label="Fechar menu"
        tabindex="-1"
    ></button>

    <aside
        data-mobile-menu-panel
        @class([
            'absolute inset-y-0 z-10 flex flex-col shadow-xl',
            'ui-mobile-drawer bg-sidebar text-white' => $side === 'left',
            'ui-site-nav-drawer bg-white p-6' => $side === 'right',
            'left-0' => $side === 'left',
            'right-0' => $side === 'right',
        ])
        role="dialog"
        aria-modal="true"
        aria-label="Menu de navegação"
    >
        {{ $slot }}
    </aside>
</div>
