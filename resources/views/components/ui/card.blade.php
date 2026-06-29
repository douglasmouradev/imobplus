@props(['hover' => false, 'padding' => true])

<div {{ $attributes->class([
    'ui-card',
    'ui-card-hover' => $hover,
    'p-6' => $padding,
]) }}>
    {{ $slot }}
</div>
