@props(['label' => null, 'hint' => null])

@php
    $fieldName = $attributes->get('name');
    $fieldId = $attributes->get('id') ?? ($fieldName ? 'field-'.$fieldName : null);
    $hasError = $fieldName && $errors->has($fieldName);
@endphp

<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label @if($fieldId) for="{{ $fieldId }}" @endif class="ui-label">{{ $label }}</label>
    @endif
    <input
        {{ $attributes->except(['label', 'hint', 'class'])->merge(['id' => $fieldId])->class(['ui-input', 'ui-input-error' => $hasError]) }}
    />
    @if ($hasError)
        <p class="ui-field-error" id="{{ $fieldId }}-error">{{ $errors->first($fieldName) }}</p>
    @endif
    @if ($hint)
        <p class="ui-hint">{{ $hint }}</p>
    @endif
</div>
