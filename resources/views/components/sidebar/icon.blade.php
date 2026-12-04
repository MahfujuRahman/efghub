{{--
    Coloured sidebar icon tile (social-cart-app x-sidebar.icon). The hue is picked from the icon path, so each
    menu item always keeps its own colour; the current page gets a solid accent tile. `sb-icon` keeps the
    tile visible when the sidebar is collapsed to its icon rail. The sidebar is dark in both themes, so the
    tints are made for a dark background.
--}}
@props(['icon', 'active' => false])
@php
    $palette = [
        'bg-violet-500/10 text-violet-400',
        'bg-sky-500/10 text-sky-400',
        'bg-emerald-500/10 text-emerald-400',
        'bg-amber-500/10 text-amber-400',
        'bg-rose-500/10 text-rose-400',
        'bg-fuchsia-500/10 text-fuchsia-400',
        'bg-cyan-500/10 text-cyan-400',
        'bg-indigo-500/10 text-indigo-400',
    ];
    $soft = $palette[crc32($icon) % count($palette)];
@endphp
<span @class(['sb-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-md', 'bg-accent text-on-accent' => $active, $soft => ! $active]) aria-hidden="true">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
</span>
