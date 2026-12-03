{{-- Mobile overlay: closes the sidebar (resources/js/admin/helpers/layout.js). --}}
<div data-sidebar-overlay data-action="close-sidebar" class="fixed inset-0 z-30 hidden bg-heading/40 lg:hidden"></div>

@php($branding ??= \App\Repositories\BrandingSettingRepository::config())

<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-line bg-sidebar transition-transform duration-200 lg:translate-x-0"
    aria-label="{{ __('Admin navigation') }}"
>
    <div class="flex h-16 items-center gap-3 border-b border-line px-5">
        @if ($branding['logo']?->url)
            <img src="{{ $branding['logo']->url }}" alt="" class="h-9 w-9 rounded-sm object-contain">
        @else
            <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-brand text-sm font-bold text-on-accent" aria-hidden="true">
                {{ mb_strtoupper(mb_substr((string) $branding['site_name'], 0, 1)) }}
            </span>
        @endif
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-heading">{{ $branding['site_name'] }}</p>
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

        {{-- Website content (Phase 03) --}}
        @canany(['page.view', 'banner.view', 'faq.view', 'seo-meta.view', 'contact-message.view'])
            <x-sidebar.group
                id="website_section"
                :title="__('Website')"
                icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                :open="request()->is('admin/cms/*')"
                :active="request()->is('admin/cms/*')"
            >
                @can('page.view')
                    <x-sidebar.link submenu :href="route('admin.page.index')" :title="__('Pages')" :active="request()->routeIs('admin.page.*')" />
                @endcan
                @can('banner.view')
                    <x-sidebar.link submenu :href="route('admin.banner.index')" :title="__('Banners')" :active="request()->routeIs('admin.banner.*')" />
                @endcan
                @can('faq.view')
                    <x-sidebar.link submenu :href="route('admin.faq.index')" :title="__('FAQ')" :active="request()->routeIs('admin.faq.*')" />
                @endcan
                @can('seo-meta.view')
                    <x-sidebar.link submenu :href="route('admin.seo-meta.index')" :title="__('SEO')" :active="request()->routeIs('admin.seo-meta.*')" />
                @endcan
                @can('contact-message.view')
                    <x-sidebar.link submenu :href="route('admin.contact-message.index')" :title="__('Contact messages')" :active="request()->routeIs('admin.contact-message.*')" />
                @endcan
            </x-sidebar.group>
        @endcanany

        {{-- Settings --}}
        @canany(['branding.view', 'general-setting.view'])
            <x-sidebar.group
                id="settings_section"
                :title="__('Settings')"
                icon="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"
                :open="request()->is('admin/settings/*')"
                :active="request()->is('admin/settings/*')"
            >
                @can('branding.view')
                    <x-sidebar.link submenu :href="route('admin.branding.index')" :title="__('Branding')" :active="request()->routeIs('admin.branding.*')" />
                @endcan
                @can('general-setting.view')
                    <x-sidebar.link submenu :href="route('admin.general-setting.index')" :title="__('General')" :active="request()->routeIs('admin.general-setting.*')" />
                @endcan
            </x-sidebar.group>
        @endcanany
    </nav>
</aside>
