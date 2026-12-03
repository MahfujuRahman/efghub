{{-- Sidebar link (social-cart-app API: href, title, icon = SVG path `d`, active, submenu). `submenu` renders the nested child style. --}}
@props(['href' => '#', 'title' => '', 'icon' => null, 'active' => false, 'submenu' => false])

@if ($submenu)
    <a
        href="{{ $href }}"
        @if ($active) aria-current="page" @endif
        @class([
            'block rounded-sm px-3 py-1.5 text-[13px] transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40',
            'bg-chip font-semibold text-accent' => $active,
            'text-muted hover:bg-hover hover:text-heading' => ! $active,
        ])
    >{{ $title }}</a>
@else
    <a
        href="{{ $href }}"
        @if ($active) aria-current="page" @endif
        @class([
            'flex items-center gap-3 rounded-sm px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40',
            'bg-chip text-heading' => $active,
            'text-muted hover:bg-hover hover:text-heading' => ! $active,
        ])
    >
        @if ($icon)
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        @endif
        <span>{{ $title }}</span>
    </a>
@endif
