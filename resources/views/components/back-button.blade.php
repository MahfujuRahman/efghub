@props([
    'backRoute',
])
<a href="{{ $backRoute }}"
   class="inline-flex items-center gap-2 rounded-sm border border-line bg-chip px-4 py-2.5 text-sm font-medium text-body transition-colors hover:bg-chip-hover hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40">
    <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
    {{ __('Back') }}
</a>
