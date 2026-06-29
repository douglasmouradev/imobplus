@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $classes = collect([
        'ui-btn',
        match ($size) {
            'sm' => 'ui-btn-sm',
            'lg' => 'ui-btn-lg',
            default => 'ui-btn-md',
        },
        match ($variant) {
            'secondary' => 'ui-btn-secondary',
            'ghost' => 'ui-btn-ghost',
            'danger' => 'ui-btn-danger',
            default => 'ui-btn-primary',
        },
    ])->implode(' ');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
