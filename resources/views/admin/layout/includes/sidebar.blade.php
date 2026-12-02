{{-- Mobile overlay: closes the sidebar (resources/js/admin/helpers/layout.js). --}}
<div data-sidebar-overlay data-action="close-sidebar" class="fixed inset-0 z-30 hidden bg-heading/40 lg:hidden"></div>

<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-sidebar transition-transform duration-200 lg:translate-x-0"
    aria-label="{{ __('Admin navigation') }}"
>
    <div class="flex h-16 items-center gap-3 border-b border-line px-5">
        <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-brand text-sm font-bold text-on-accent" aria-hidden="true">
            {{ mb_strtoupper(mb_substr((string) config('app.name'), 0, 1)) }}
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-heading">{{ config('app.name') }}</p>
            <p class="text-xs text-muted">{{ __('Admin portal') }}</p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3">
        @can('dashboard.view')
            <x-sidebar.link
                :href="route('admin.dashboard')"
                :title="__('Dashboard')"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                :active="request()->routeIs('admin.dashboard')"
            />
        @endcan
    </nav>
</aside>
