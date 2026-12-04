@php
    $admin = auth('admin')->user();
    $adminName = $admin?->name ?? __('Administrator');
    $adminInitials = collect(explode(' ', $adminName))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'A';
    // Rendered here as well as polled, so the badge is right on first paint.
    $headerAlerts = app(\App\Services\Admin\HeaderService::class)->alerts();
    $iconButton = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-chip hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40';
    $menuItem = 'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm text-body transition-colors hover:bg-chip hover:text-heading';
@endphp
<header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-card px-4 sm:px-6">
    <button type="button" data-action="toggle-sidebar" aria-controls="admin-sidebar" aria-expanded="false" aria-label="{{ __('Open navigation') }}" class="{{ $iconButton }} border border-line lg:hidden">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <button type="button" data-action="toggle-collapse" aria-label="{{ __('Collapse menu') }}" title="{{ __('Collapse menu') }}" class="{{ $iconButton }} hidden lg:flex">
        <svg class="sb-toggle-icon h-5 w-5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
    </button>

    <h1 class="truncate text-base font-semibold text-heading md:sr-only">@yield('title')</h1>

    {{-- Global search: admin screens and website records the admin may open. --}}
    <div class="relative hidden w-full max-w-2xl flex-1 md:block" data-admin-search data-url="{{ route('admin.header.search') }}">
        <div class="flex items-center gap-2 rounded-lg border border-line bg-field px-3 py-2 transition-colors focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/25">
            <svg class="h-4 w-4 shrink-0 text-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" data-search-input autocomplete="off" aria-label="{{ __('Search') }}" placeholder="{{ __('Search pages, FAQs, messages, settings…') }}" class="w-full min-w-0 bg-transparent text-sm text-body placeholder:text-faint focus:outline-none [&::-webkit-search-cancel-button]:hidden">
            <kbd class="hidden shrink-0 rounded border border-line px-1.5 py-0.5 text-[10px] text-faint lg:inline">/</kbd>
        </div>
        <div data-search-panel class="absolute inset-x-0 z-40 mt-2 hidden max-h-96 overflow-y-auto rounded-xl border border-line bg-card p-2 shadow-lg">
            <div data-search-results></div>
        </div>
    </div>

    <div class="ml-auto flex items-center gap-1">
        {{-- Local time, filled in and kept ticking by layout.js in the admin's own timezone. --}}
        <div class="hidden flex-col items-end px-3 leading-tight xl:flex" data-clock>
            <span class="text-sm font-semibold tabular-nums text-heading" data-clock-time></span>
            <span class="text-[10px] text-faint" data-clock-date></span>
        </div>

        <a href="{{ url('/') }}" target="_blank" rel="noopener" title="{{ __('View website') }}" aria-label="{{ __('View website') }}" class="{{ $iconButton }} hidden sm:flex">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>

        <button type="button" data-action="toggle-theme" title="{{ __('Switch light / dark') }}" aria-label="{{ __('Switch light / dark') }}" class="{{ $iconButton }}">
            <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        </button>

        {{-- Alerts --}}
        <div class="relative" data-alerts>
            <button type="button" data-alerts-toggle title="{{ __('Needs attention') }}" aria-label="{{ __('Needs attention') }}" aria-haspopup="true" class="{{ $iconButton }} relative">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span data-alerts-badge class="{{ $headerAlerts['total'] ? '' : 'hidden' }} absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-danger px-1 text-[10px] font-bold text-white ring-2 ring-card">{{ $headerAlerts['total'] > 99 ? '99+' : $headerAlerts['total'] }}</span>
            </button>
            <div data-alerts-panel class="absolute right-0 z-40 mt-2 hidden w-80 overflow-hidden rounded-xl border border-line bg-card shadow-lg">
                <div class="flex items-center justify-between border-b border-line px-4 py-3">
                    <p class="text-sm font-semibold text-heading">{{ __('Needs attention') }}</p>
                    <span data-alerts-total class="text-xs text-muted"></span>
                </div>
                <div data-alerts-list data-url="{{ route('admin.header.alerts') }}" class="max-h-80 overflow-y-auto"></div>
            </div>
        </div>

        {{-- Account --}}
        <div class="relative ml-1" data-account>
            <button type="button" data-account-toggle aria-label="{{ __('Account menu') }}" aria-haspopup="true" class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-xs font-semibold text-on-accent transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/40">{{ $adminInitials }}</button>
            <div data-account-panel class="absolute right-0 z-40 mt-2 hidden w-60 overflow-hidden rounded-xl border border-line bg-card shadow-lg">
                <div class="border-b border-line px-4 py-3">
                    <p class="truncate text-sm font-semibold text-heading">{{ $adminName }}</p>
                    <p class="truncate text-xs text-muted">{{ $admin?->email }}</p>
                    <span class="mt-2 inline-flex rounded-full bg-chip px-2 py-0.5 text-[11px] font-medium text-muted">{{ $admin?->getRoleNames()->first() ?: __('No role') }}</span>
                </div>
                <div class="p-1.5">
                    <a href="{{ route('admin.logout') }}" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-sm text-danger transition-colors hover:bg-danger/10">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        {{ __('Sign out') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
