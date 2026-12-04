{{-- Active / inactive segmented radio group (social-cart-app x-form.status API: name, label, selected, req, col). --}}
@props([
    'name',
    'label' => '',
    'selected' => 'active',
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
])
@php
    $inputId = $name.'_field';
    // Keep the user's choice when validation bounces the form back
    $current = old($name, $selected instanceof \BackedEnum ? $selected->value : $selected);

    $segments = [
        ['value' => 'active', 'label' => __('Active'), 'checked' => 'peer-checked:bg-success/15 peer-checked:text-success'],
        ['value' => 'inactive', 'label' => __('Inactive'), 'checked' => 'peer-checked:bg-danger/15 peer-checked:text-danger'],
    ];
@endphp

<div class="{{ $col }} mb-4">
    @if ($label)
        {{-- A radio group has no single control to point `for` at, so this is a plain label --}}
        <span id="{{ $inputId }}_label" class="mb-1.5 block text-sm font-medium text-heading">
            {{ $label }}
            @if ($req)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </span>
    @endif

    <div role="radiogroup" aria-labelledby="{{ $inputId }}_label"
         class="inline-flex gap-1 rounded-full border bg-field p-1 @error($name) border-danger @else border-line-strong @enderror">
        @foreach ($segments as $i => $segment)
            <label class="relative cursor-pointer">
                <input
                    type="radio"
                    name="{{ $name }}"
                    id="{{ $inputId.'_'.$segment['value'] }}"
                    value="{{ $segment['value'] }}"
                    class="peer sr-only"
                    @checked($current === $segment['value'])
                    @required($req && $i === 0)
                />
                <span class="flex items-center justify-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-medium text-muted transition-colors select-none hover:bg-chip hover:text-body peer-focus-visible:ring-2 peer-focus-visible:ring-inset peer-focus-visible:ring-accent/50 {{ $segment['checked'] }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ $segment['label'] }}
                </span>
            </label>
        @endforeach
    </div>

    <x-input-error :id="'error-'.$inputId" :for="$name" :messages="$errors->get($name)" />
</div>
