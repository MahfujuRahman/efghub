{{--
    Image upload box with preview (social-cart-app x-form.media-selector API: name, label, accept, previewId,
    req, col, size, hint, savedImage, deleteRoute). Images only, never SVG (an SVG can carry scripts).
    Preview, drag & drop and the remove ✕: resources/js/admin/helpers/media-selector.js (no inline onchange).
--}}
@props([
    'name',
    'label' => '',
    'accept' => '.png,.jpg,.jpeg,.webp',
    'defaultImage' => 'admin/media/transparent.svg',
    'previewId' => 'imagePreview',
    'req' => false,
    'col' => null,
    'size' => 'md',  // xs | sm | md (default) | lg | square | video
    'hint' => null,  // e.g. "PNG or JPG · max 2MB"
    'savedImage' => null, // existing image URL (edit mode); shown on load, server-deletable
    'deleteRoute' => null, // URL the remove ✕ hits to delete savedImage
])
@php
    $colClasses = $col ?? 'mt-5 mb-3';

    $sizeClasses = match ($size) {
        'xs' => 'h-24',
        'sm' => 'h-32',
        'lg' => 'h-56',
        'square' => 'aspect-square',
        'video' => 'aspect-video',
        default => 'h-40',
    };

    $isCompact = in_array($size, ['xs', 'sm'], true);
    $hintText = $hint ?? __('PNG or JPG');
    $inputId = $name.'-input';
@endphp

<div class="{{ $colClasses }}">
    @if ($label)
        <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-heading">
            {{ $label }}
            @if ($req)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <label class="media-dropzone group relative flex {{ $sizeClasses }} w-full cursor-pointer flex-col items-center justify-center gap-2 overflow-hidden rounded-xl border border-dashed border-line-strong bg-section/60 px-4 text-center transition-all hover:border-accent hover:bg-accent/5"
           data-preview-id="{{ $previewId }}"
           @if ($savedImage) data-saved-src="{{ $savedImage }}" @endif
           @if ($deleteRoute) data-delete-route="{{ $deleteRoute }}" @endif>
        <span class="flex {{ $isCompact ? 'h-8 w-8' : 'h-12 w-12' }} items-center justify-center rounded-xl bg-accent/10 text-accent ring-4 ring-accent/5 transition-transform group-hover:-translate-y-0.5">
            <i class="fas fa-cloud-arrow-up {{ $isCompact ? 'text-xs' : 'text-lg' }}" aria-hidden="true"></i>
        </span>
        <span class="{{ $isCompact ? 'text-xs' : 'text-sm' }} leading-snug">
            <span class="font-semibold text-accent">{{ __('Click to upload') }}</span>
            <span class="text-muted">{{ __('or drag & drop') }}</span>
        </span>
        @unless ($isCompact)
            <span class="rounded-full bg-card px-2.5 py-0.5 text-[11px] text-faint ring-1 ring-line">{{ $hintText }}</span>
        @endunless

        {{-- Preview: the saved image in edit mode, else the transparent placeholder. --}}
        <img
            src="{{ $savedImage ?: asset($defaultImage) }}"
            data-default="{{ asset($defaultImage) }}"
            alt=""
            class="uploaded-media pointer-events-none absolute inset-0 h-full w-full object-contain"
            id="{{ $previewId }}"
        />

        {{-- The input must come before the remove <button>: a label activates its FIRST labelable descendant. --}}
        <input
            type="file"
            name="{{ $name }}"
            id="{{ $inputId }}"
            class="media-input hidden"
            accept="{{ $accept }}"
            aria-describedby="error-{{ $previewId }}"
            {{ $attributes }}
        />

        <button type="button" title="{{ __('Remove') }}" aria-label="{{ __('Remove') }}"
                class="media-remove absolute top-2 right-2 z-10 hidden h-7 w-7 cursor-pointer items-center justify-center rounded-full bg-heading/70 text-white transition-colors hover:bg-danger">
            <i class="fas fa-xmark text-xs" aria-hidden="true"></i>
        </button>
    </label>

    <x-input-error :id="'error-'.$previewId" :for="$name" :messages="$errors->get($name)" />
</div>
