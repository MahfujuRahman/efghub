{{--
    Text-type input (social-cart-app x-form.input API: name, label, type, value, placeholder, req, col).
    Fixes: the label's `for` and the input's `id` are the same value; the label is escaped;
    errors are linked with aria-describedby and filled by the shared .axios_form handler.
--}}
@props([
    'name',
    'inputId' => null,
    'label' => '',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
    'disabled' => false,
    'autocomplete' => null,
])

@php
    $id = $inputId ?? str_replace(['.', '[', ']'], ['-', '-', ''], $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
@endphp

<div class="{{ $col }}">
    @if ($label !== '')
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-heading">
            {{ $label }}
            @if ($req)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $type === 'password' ? '' : old($errorKey, $value) }}"
        @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @required($req)
        @disabled($disabled)
        aria-describedby="error-{{ $id }}"
        @if ($hasError) aria-invalid="true" @endif
        {{ $attributes->class([
            'block w-full rounded-sm border bg-field px-3 py-2.5 text-sm text-heading placeholder:text-faint',
            'focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 disabled:cursor-not-allowed disabled:bg-chip',
            'border-danger' => $hasError,
            'border-line-strong' => ! $hasError,
        ]) }}
    />

    <x-input-error :id="'error-'.$id" :for="$errorKey" :messages="$errors->get($errorKey)" />
</div>
