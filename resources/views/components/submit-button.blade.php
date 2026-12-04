{{-- Primary submit button with a loading state toggled by the .axios_form handler. --}}
@props(['label' => __('Save')])

<button
    type="submit"
    {{ $attributes->class('inline-flex items-center justify-center gap-2 rounded-sm bg-accent px-6 py-2.5 text-sm font-semibold text-on-accent transition-colors hover:bg-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40 disabled:cursor-not-allowed disabled:opacity-60') }}
>
    <svg data-loading-icon class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg>
    <span>{{ $label }}</span>
</button>
