{{-- One section card (Home page and Menus screens): number, title, what it is, an optional "Add" button, then its content. --}}
<section @isset($sectionId) id="{{ $sectionId }}" @endisset class="scroll-mt-20 rounded-sm border border-line bg-card">
    <div class="flex flex-col gap-3 border-b border-line px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent/10 text-xs font-bold text-accent">{{ $number }}</span>
            <div>
                <h3 class="text-sm font-semibold text-heading">{{ $heading }}</h3>
                <p class="mt-0.5 text-xs text-muted">{{ $hint }}</p>
            </div>
        </div>
        @if (! empty($addRoute))
            @can($addPermission ?? 'banner.create')
                <a href="{{ $addRoute }}" class="inline-flex shrink-0 items-center gap-1.5 self-start rounded-sm border border-accent/40 px-3 py-1.5 text-xs font-semibold text-accent transition-colors hover:bg-accent/10 sm:self-auto">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ $addLabel }}
                </a>
            @endcan
        @endif
    </div>
    <div class="px-6 py-5">
        {{ $slot ?? '' }}
    </div>
</section>
