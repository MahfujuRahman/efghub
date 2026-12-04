{{-- Sidebar link (social-cart-app API: href, title, icon = SVG path `d`, active, submenu). `submenu` renders the nested child style. --}}
@props(['href' => '#', 'title' => '', 'icon' => null, 'active' => false, 'submenu' => false])

@if ($submenu)
    <a href="{{ $href }}" @class(['sb-sublink', 'is-active' => $active]) @if ($active) aria-current="page" @endif><span>{{ $title }}</span></a>
@else
    <a href="{{ $href }}" @class(['sb-link', 'is-active' => $active]) @if ($active) aria-current="page" @endif>
        @if ($icon)
            <x-sidebar.icon :icon="$icon" :active="$active" />
        @endif
        <span class="sb-text">{{ $title }}</span>
    </a>
@endif
