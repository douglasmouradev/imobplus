@props(['label' => null, 'hint' => null])

@php
    $fieldName = $attributes->get('name');
    $fieldId = $attributes->get('id') ?? ($fieldName ? 'field-'.$fieldName : null);
    $hasError = $fieldName && $errors->has($fieldName);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label @if($fieldId) for="{{ $fieldId }}" @endif class="ui-label">{{ $label }}</label>
    @endif
    <textarea
        {{ $attributes->except(['label', 'hint'])->merge(['id' => $fieldId])->class(['ui-textarea', 'ui-input-error' => $hasError]) }}
    >{{ $slot }}</textarea>
    @if ($hasError)
        <p class="ui-field-error" id="{{ $fieldId }}-error">{{ $errors->first($fieldName) }}</p>
    @endif
    @if ($hint)
        <p class="ui-hint">{{ $hint }}</p>
    @endif
</div>
