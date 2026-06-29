@props([
    'href' => null,
    'size' => 'md',
    'showText' => true,
    'variant' => 'default',
])

@php
    $sizes = [
        'sm' => ['img' => 'h-7 w-7', 'text' => 'text-lg'],
        'md' => ['img' => 'h-9 w-9', 'text' => 'text-xl'],
        'lg' => ['img' => 'h-12 w-12', 'text' => 'text-2xl'],
    ];
    $s = $sizes[$size] ?? $sizes['md'];
    $textClass = $variant === 'light' ? 'text-white' : 'text-ink';
@endphp

<a {{ $attributes->class(['inline-flex items-center gap-2.5 transition hover:opacity-90']) }} href="{{ $href ?? route('home') }}">
    <img
        src="{{ asset('images/logo.png') }}"
        alt="{{ config('imobplus.name') }}"
        class="{{ $s['img'] }} rounded-lg object-cover"
        width="48"
        height="48"
    >
    @if ($showText)
        <span class="font-[family-name:var(--font-display)] {{ $s['text'] }} tracking-tight {{ $textClass }}">
            {{ config('imobplus.name') }}
        </span>
    @endif
</a>
