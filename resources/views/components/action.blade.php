{{--
    Row action buttons of a DataTable (social-cart-app x-action API).
    Fixes: no inline onclick — status and delete are `data-action` buttons handled in
    resources/js/admin/helpers/core.js; the status change is a POST.
--}}
@props([
    'canEdit' => false,
    'canDelete' => false,
    'canUpdate' => false,
    'canView' => false,
    'editRoute' => '#',
    'viewRoute' => '#',
    'statusUpdateRoute' => '#',
    'deleteRoute' => '#',
    'status' => false,
])

@php
    $base = 'group flex h-8 w-8 items-center justify-center rounded-sm border border-line bg-chip text-muted transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40';
@endphp

<div class="status-buttons flex flex-wrap items-center justify-center gap-1.5">

    {{-- View --}}
    @if ($canView)
        <a href="{{ $viewRoute }}" title="{{ __('View') }}" aria-label="{{ __('View') }}" class="{{ $base }} hover:text-info hover:border-info/30">
            <i class="fas fa-eye text-sm" aria-hidden="true"></i>
        </a>
    @endif

    {{-- Edit --}}
    @if ($canEdit)
        <a href="{{ $editRoute }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}" class="{{ $base }} hover:text-accent hover:border-accent/30">
            <i class="fas fa-pen text-sm" aria-hidden="true"></i>
        </a>
    @endif

    {{-- Status toggle --}}
    @if ($canUpdate)
        <button type="button" data-action="change-status" data-url="{{ $statusUpdateRoute }}"
                title="{{ $status ? __('Deactivate') : __('Activate') }}" aria-label="{{ $status ? __('Deactivate') : __('Activate') }}"
                class="{{ $base }} hover:text-success hover:border-success/30">
            <i class="fas {{ $status ? 'fa-times' : 'fa-check' }} text-sm" aria-hidden="true"></i>
        </button>
    @endif

    {{-- Delete --}}
    @if ($canDelete)
        <button type="button" data-action="delete-item" data-url="{{ $deleteRoute }}" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}"
                class="{{ $base }} hover:text-danger hover:border-danger/30">
            <i class="fas fa-trash text-sm" aria-hidden="true"></i>
        </button>
    @endif
</div>
