@php($admin = auth('admin')->user())

<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-line bg-card px-4 sm:px-6">
    <div class="flex items-center gap-3">
        <button
            type="button"
            data-action="toggle-sidebar"
            aria-controls="admin-sidebar"
            aria-label="{{ __('Open navigation') }}"
            class="flex h-10 w-10 items-center justify-center rounded-sm border border-line text-muted hover:bg-chip hover:text-heading lg:hidden"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <h1 class="text-base font-semibold text-heading">@yield('title')</h1>
    </div>

    @if ($admin)
        <div class="flex items-center gap-4">
            <div class="hidden text-right sm:block">
                <p class="text-sm font-medium text-heading">{{ $admin->name }}</p>
                <p class="text-xs text-muted">{{ $admin->getRoleNames()->implode(', ') ?: __('No role') }}</p>
            </div>

            {{-- Plain link, as in social-cart-app: admin-logout is a GET route. --}}
            <a href="{{ route('admin.logout') }}" class="rounded-sm border border-line-strong px-3 py-2 text-sm font-medium text-heading hover:bg-chip">
                {{ __('Sign out') }}
            </a>
        </div>
    @endif
</header>
