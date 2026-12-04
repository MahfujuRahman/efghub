{{-- Mobile overlay: closes the sidebar (resources/js/admin/helpers/layout.js). --}}
<div data-sidebar-overlay data-action="close-sidebar" class="fixed inset-0 z-30 hidden bg-heading/50 lg:hidden"></div>

@php
    $branding ??= \App\Repositories\BrandingSettingRepository::config();
    $admin = auth('admin')->user();
    $initials = collect(explode(' ', (string) ($admin?->name ?? '')))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') ?: 'A';
@endphp

<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r transition-transform duration-200 lg:translate-x-0"
    aria-label="{{ __('Admin navigation') }}"
>
    {{-- Brand --}}
    <div class="sb-brand flex h-16 shrink-0 items-center gap-3 border-b sb-divider px-5">
        @if ($branding['logo']?->url)
            <img src="{{ $branding['logo']->url }}" alt="" class="sb-brand-mark h-9 w-9 rounded-lg bg-white object-contain p-0.5">
        @else
            <span class="sb-brand-mark flex h-9 w-9 items-center justify-center rounded-lg bg-accent text-sm font-bold text-on-accent" aria-hidden="true">
                {{ mb_strtoupper(mb_substr((string) $branding['site_name'], 0, 1)) }}
            </span>
        @endif
        <div class="sb-label min-w-0">
            <p class="sb-brand-name truncate text-sm font-semibold">{{ $branding['site_name'] }}</p>
            <p class="sb-brand-sub text-xs">{{ __('Admin portal') }}</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 pb-4">
        <p class="sb-eyebrow">{{ __('General') }}</p>
        @can('dashboard.view')
            <x-sidebar.link
                :href="route('admin.dashboard')"
                :title="__('Dashboard')"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                :active="request()->routeIs('admin.dashboard')"
            />
        @endcan

        @canany(['home-page.view', 'menu-item.view', 'page.view', 'banner.view', 'faq.view', 'seo-meta.view', 'contact-message.view', 'branding.view', 'general-setting.view'])
            <p class="sb-eyebrow">{{ __('Manage') }}</p>

            @canany(['home-page.view', 'menu-item.view', 'page.view', 'banner.view', 'faq.view', 'seo-meta.view', 'contact-message.view'])
                @php($websiteActive = request()->routeIs('admin.home-page.*', 'admin.menu-item.*', 'admin.page.*', 'admin.banner.*', 'admin.faq.*', 'admin.seo-meta.*', 'admin.contact-message.*'))
                <x-sidebar.group
                    id="website_menu"
                    :title="__('Website')"
                    icon="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    :open="$websiteActive"
                    :active="$websiteActive"
                >
                    @can('home-page.view')
                        <x-sidebar.link submenu :href="route('admin.home-page.index')" :title="__('Home page')" :active="request()->routeIs('admin.home-page.*')" />
                    @endcan
                    @can('menu-item.view')
                        <x-sidebar.link submenu :href="route('admin.menu-item.index')" :title="__('Menus')" :active="request()->routeIs('admin.menu-item.*')" />
                    @endcan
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

            @canany(['branding.view', 'general-setting.view'])
                @php($settingsActive = request()->routeIs('admin.branding.*', 'admin.general-setting.*'))
                <x-sidebar.group
                    id="settings_menu"
                    :title="__('Settings')"
                    icon="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"
                    :open="$settingsActive"
                    :active="$settingsActive"
                >
                    @can('branding.view')
                        <x-sidebar.link submenu :href="route('admin.branding.index')" :title="__('Branding')" :active="request()->routeIs('admin.branding.*')" />
                    @endcan
                    @can('general-setting.view')
                        <x-sidebar.link submenu :href="route('admin.general-setting.index')" :title="__('General')" :active="request()->routeIs('admin.general-setting.*')" />
                    @endcan
                </x-sidebar.group>
            @endcanany
        @endcanany
    </nav>

    {{-- User --}}
    @if ($admin)
        <div class="sb-user flex items-center gap-3 border-t px-4 py-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent text-xs font-semibold text-on-accent" aria-hidden="true">{{ $initials }}</span>
            <div class="sb-label min-w-0 flex-1">
                <p class="sb-user-name truncate text-sm font-medium">{{ $admin->name }}</p>
                <p class="sb-user-role truncate text-xs">{{ $admin->getRoleNames()->first() ?: __('No role') }}</p>
            </div>
            <a href="{{ route('admin.logout') }}" title="{{ __('Sign out') }}" aria-label="{{ __('Sign out') }}" class="sb-label sb-user-signout flex h-8 w-8 items-center justify-center rounded-md">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </a>
        </div>
    @endif
</aside>
