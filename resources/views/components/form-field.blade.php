@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'help' => null,
    'inputmode' => null,
    'autocomplete' => null,
    'accept' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'rows' => 3,
])

@php
$dotName = str_replace(['[', ']'], ['.', ''], $name);
    $fieldId = $id ?? 'field_' . str_replace('.', '_', $dotName);
    $resolvedValue = old($dotName, $value);
    $errorMsg = $errors->first($dotName);
    $hasError = $errorMsg !== '';
    $resolvedInputmode = $inputmode ?? match ($type) {
        'number' => 'decimal',
        'tel' => 'tel',
        'email' => 'email',
        'url' => 'url',
        default => null,
    };
@endphp

<div {{ $attributes->merge(['class' => 'mb-0']) }}>
    <label for="{{ $fieldId }}" class="form-label fw-medium">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
            <span class="visually-hidden">(wajib diisi)</span>
        @endif
    </label>

    @if ($type === 'select')
        <select id="{{ $fieldId }}"
                name="{{ $name }}"
                class="form-select @if ($hasError) is-invalid @endif"
                @if ($required) required @endif>
            {{ $slot }}
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $fieldId }}"
                  name="{{ $name }}"
                  rows="{{ $rows }}"
                  class="form-control @if ($hasError) is-invalid @endif"
                  @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                  @if ($required) required @endif>{{ $resolvedValue }}</textarea>
    @else
        <input type="{{ $type }}"
               id="{{ $fieldId }}"
               name="{{ $name }}"
               @if ($type !== 'file' && $type !== 'password') value="{{ $resolvedValue }}" @endif
               class="form-control @if ($hasError) is-invalid @endif"
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @if ($resolvedInputmode) inputmode="{{ $resolvedInputmode }}" @endif
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @if ($accept) accept="{{ $accept }}" @endif
               @if ($min !== null) min="{{ $min }}" @endif
               @if ($max !== null) max="{{ $max }}" @endif
               @if ($step !== null) step="{{ $step }}" @endif
               @if ($required) required @endif>
    @endif

    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif

    @if ($hasError)
        <div class="invalid-feedback d-block">{{ $errorMsg }}</div>
    @endif
</div>
