{{--
    Sidebar collapsible group (social-cart-app API: :id :title :icon :active :open).
    Slot holds <x-sidebar.link submenu /> children. `icon` is an SVG path `d` string.
    `active` highlights the parent when one of its children is the current page.
    Toggled by the `toggle-menu` action (resources/js/admin/helpers/layout.js), no inline onclick.
--}}
@props([
    'id' => null,
    'title' => '',
    'icon' => null,
    'open' => false,
    'active' => false,
])

{{-- data-active marks the group holding the current page; toggle-menu never auto-closes it. --}}
<div data-sidebar-group @if ($active) data-active @endif>
    <button type="button" data-action="toggle-menu" aria-expanded="{{ $open ? 'true' : 'false' }}" @if ($id) aria-controls="{{ $id }}" @endif
            @class([
                'flex w-full items-center gap-3 rounded-sm px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40',
                'bg-chip text-heading' => $active,
                'text-muted hover:bg-hover hover:text-heading' => ! $active,
            ])>
        @if ($icon)
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        @endif
        <span class="flex-1 text-left">{{ $title }}</span>
        <svg @class(['submenu-chevron h-4 w-4 transition-transform duration-200', 'rotate-90' => $open, 'text-accent' => $active]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>
    <div @if ($id) id="{{ $id }}" @endif class="submenu mt-0.5 mb-1 pl-5 {{ $open ? '' : 'hidden' }}">
        <div class="space-y-0.5 border-l border-line pl-2">
            {{ $slot }}
        </div>
    </div>
</div>
