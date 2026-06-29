@props(['title', 'description' => null, 'eyebrow' => null])

<div {{ $attributes->class(['ui-page-header mb-8 flex flex-col gap-4 sm:mb-10 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="text-sm text-ink-muted">{{ $eyebrow }}</p>
        @endif
        <h1>{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 max-w-2xl text-sm text-ink-muted sm:text-base">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="ui-page-header-actions">{{ $actions }}</div>
    @endif
</div>
