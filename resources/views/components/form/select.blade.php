{{--
    Select (social-cart-app x-form.select API: name, label, options, selected, req, placeholder, col).
    Same fixes as x-form.input: label `for` = select id, escaped label, errors linked with aria-describedby.
--}}
@props([
    'name',
    'label' => '',
    'options' => [],
    'selected' => null,
    'req' => false,
    'placeholder' => '',
    'col' => 'col-span-12 md:col-span-6',
    'inputId' => null,
])

@php
    $id = $inputId ?? str_replace(['.', '[', ']'], ['-', '-', ''], $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $current = old($errorKey, $selected instanceof \BackedEnum ? $selected->value : $selected);
@endphp

<div class="{{ $col }} mb-4">
    @if ($label !== '')
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-heading">
            {{ $label }}
            @if ($req)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif
    <select
        name="{{ $name }}"
        id="{{ $id }}"
        @required($req)
        aria-describedby="error-{{ $id }}"
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->class([
            'select-field block w-full rounded-sm border bg-field px-3 py-2.5 text-sm text-heading',
            'focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25',
            'border-danger' => $hasError,
            'border-line-strong' => ! $hasError,
        ]) }}
    >
        @if ($placeholder)
            <option value="" disabled @selected($current === null || $current === '')>{{ $placeholder }}</option>
        @endif

        @foreach ($options as $key => $option)
            <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $option }}</option>
        @endforeach
    </select>

    <x-input-error :id="'error-'.$id" :for="$errorKey" :messages="$errors->get($errorKey)" />
</div>
