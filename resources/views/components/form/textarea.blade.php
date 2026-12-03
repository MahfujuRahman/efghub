{{--
    Textarea, optionally a Quill rich-text editor (social-cart-app x-form.textarea API: name, textAreaId,
    label, value, placeholder, col, req, rows, quill, toolbar). With :quill="true" the editor writes its
    HTML into the hidden textarea the form submits; every [data-quill] editor is started by
    resources/js/admin/helpers/quill-editor.js. Quill itself is a classic script (public/admin/js/quill.js).
--}}
@props([
    'name',
    'textAreaId' => '',
    'label' => '',
    'value' => null,
    'placeholder' => '',
    'col' => 'col-span-12',
    'req' => false,
    'rows' => 3,
    'quill' => false,
    'toolbar' => null,
])

@php
    $id = $textAreaId ?: str_replace(['.', '[', ']'], ['-', '-', ''], $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $editorId = 'editor-'.$id;
@endphp

<div class="{{ $col }} mb-4">
    @if ($label !== '')
        <label for="{{ $quill ? $editorId : $id }}" class="mb-1.5 block text-sm font-medium text-heading">
            {{ $label }}
            @if ($req)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    @if ($quill)
        <div class="quill-wrapper">
            <div id="{{ $editorId }}" class="quill-editor" data-quill data-textarea="{{ $id }}" data-placeholder="{{ $placeholder ?: ($label ? __('Enter :label here...', ['label' => mb_strtolower($label)]) : __('Enter text here...')) }}" @if ($toolbar) data-toolbar="{{ $toolbar }}" @endif></div>
            <textarea name="{{ $name }}" id="{{ $id }}" class="hidden" aria-describedby="error-{{ $id }}">{{ old($errorKey, $value) }}</textarea>
        </div>
    @else
        <textarea
            name="{{ $name }}"
            id="{{ $id }}"
            placeholder="{{ $placeholder }}"
            rows="{{ $rows }}"
            @required($req)
            aria-describedby="error-{{ $id }}"
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->class([
                'block w-full rounded-sm border bg-field px-3 py-2.5 text-sm text-heading placeholder:text-faint',
                'focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25',
                'border-danger' => $hasError,
                'border-line-strong' => ! $hasError,
            ]) }}
        >{{ old($errorKey, $value) }}</textarea>
    @endif

    <x-input-error :id="'error-'.$id" :for="$errorKey" :messages="$errors->get($errorKey)" />
</div>

@if ($quill)
    @once
        @push('styles')
            <link href="{{ asset('admin/css/quill.snow.css') }}" rel="stylesheet">
        @endpush
        @push('scripts')
            <script src="{{ asset('admin/js/quill.js') }}"></script>
        @endpush
    @endonce
@endif
