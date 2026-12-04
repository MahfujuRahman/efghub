@props([
    // `id` is the filter key the DataTable reads via request('<id>').
    'id',
    'label' => '',
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'col' => null,
])
@php
    $colClasses = $col ?? 'w-full sm:w-1/2 md:w-1/4 lg:w-1/4';
@endphp

<div class="{{ $colClasses }}">
    <div class="mb-3">
        @if ($label)
            <label for="{{ $id }}" class="mb-2 block text-[10px] font-bold uppercase tracking-wider text-muted">{{ $label }}</label>
        @endif

        <select
            name="{{ $id }}"
            id="{{ $id }}"
            class="select-field filterable w-full rounded-sm border border-line-strong bg-field px-3 py-2.5 text-sm text-heading focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25"
        >
            <option value="">{{ $placeholder ?? __('All') }}</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $selected === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    </div>
</div>
