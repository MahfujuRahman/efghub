{{-- Breadcrumb: ['Label' => url|null]; the last (null) item is the current page. --}}
@props(['items' => []])

<nav aria-label="{{ __('Breadcrumb') }}">
    <ol class="flex flex-wrap items-center gap-1.5 text-sm text-muted">
        @foreach ($items as $label => $url)
            <li class="flex items-center gap-1.5">
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-heading hover:underline">{{ $label }}</a>
                    <span aria-hidden="true" class="text-faint">/</span>
                @else
                    <span aria-current="page" class="font-medium text-heading">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
