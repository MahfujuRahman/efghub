{{--
    Sidebar collapsible group (social-cart-app API: :id :title :icon :active :open).
    Slot holds <x-sidebar.link submenu /> children. `icon` is an SVG path `d` string.
    Toggled by the `toggle-menu` action (resources/js/admin/helpers/layout.js), no inline onclick.
--}}
@props(['id' => null, 'title' => '', 'icon' => null, 'open' => false, 'active' => false])

<div data-sidebar-group @if ($active) data-active @endif>
    <button type="button" data-action="toggle-menu" aria-expanded="{{ $open ? 'true' : 'false' }}" @if ($id) aria-controls="{{ $id }}" @endif
            @class(['sb-link w-full', 'is-active' => $active])>
        @if ($icon)
            <x-sidebar.icon :icon="$icon" :active="$active" />
        @endif
        <span class="sb-text flex-1 text-left">{{ $title }}</span>
        <svg @class(['submenu-chevron sb-chevron h-4 w-4', 'is-open' => $open]) fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>
    <div @if ($id) id="{{ $id }}" @endif class="submenu sb-submenu {{ $open ? '' : 'hidden' }}">
        <div class="sb-submenu-inner space-y-0.5">
            {{ $slot }}
        </div>
    </div>
</div>
