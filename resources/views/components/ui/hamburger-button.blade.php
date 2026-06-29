@props([
    'active' => false,
    'label' => 'Abrir menu',
])

<button
    type="button"
    {{ $attributes->class([
        'ui-hamburger',
        'ui-hamburger-active' => $active,
    ]) }}
    aria-label="{{ $label }}"
>
    <span class="ui-hamburger-line"></span>
    <span class="ui-hamburger-line"></span>
    <span class="ui-hamburger-line"></span>
</button>
