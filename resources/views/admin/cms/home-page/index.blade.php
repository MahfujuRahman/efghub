@extends('admin.layout.master')
@section('title', $title ?? __('Home Page'))
@section('content')
    @php
        $addBanner = fn (string $position): string => route('admin.banner.create', ['position' => $position, 'segment' => $segment, 'back' => 'home-page']);
        $canSave = auth('admin')->user()->can('home-page.update');
    @endphp

    <div class="mb-4">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Home page') => null,
        ]" />
    </div>

    <form action="{{ route('admin.home-page.update') }}" method="POST" class="axios_form">
        @csrf
        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-semibold text-heading">{{ __('Home page') }}</h2>
                <p class="mt-0.5 text-sm text-muted">{{ __('Everything on the website home page, top to bottom. Pictures and cards are saved on their own; headings and texts with “Save texts”.') }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <a href="{{ url($segment === 'corporate' ? '/corporate' : '/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-sm border border-line bg-card px-4 py-2.5 text-sm font-medium text-body transition-colors hover:bg-chip">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    {{ __('Preview') }}
                </a>
                @if ($canSave)
                    <x-submit-button :label="__('Save texts')" />
                @endif
            </div>
        </div>

        {{-- Which home page: Individual "/" or Corporate "/corporate". --}}
        <div class="mb-5 inline-flex rounded-lg border border-line bg-card p-1" role="tablist">
            @foreach ($segments as $value => $label)
                <a href="{{ route('admin.home-page.index', ['segment' => $value]) }}" role="tab" aria-selected="{{ $segment === $value ? 'true' : 'false' }}"
                   @class([
                       'rounded-md px-4 py-1.5 text-sm font-medium transition-colors',
                       'bg-accent text-on-accent' => $segment === $value,
                       'text-muted hover:text-heading' => $segment !== $value,
                   ])>{{ $label }}</a>
            @endforeach
        </div>

        <div class="space-y-5">
            @component('admin.cms.home-page.partials.section', [
                'number' => 1, 'heading' => __('Hero banner'),
                'hint' => __('The large picture at the top. Only the first active one is shown.'),
                'addRoute' => $addBanner('hero'), 'addLabel' => __('Add hero'),
            ])
                @include('admin.cms.home-page.partials.banners', ['banners' => $banners['hero'], 'empty' => __('No hero banner yet — the built-in picture and the site name are shown.')])
            @endcomponent

            @component('admin.cms.home-page.partials.section', [
                'number' => 2, 'heading' => __('How can we help?'),
                'hint' => __('The row of quick-link tiles under the hero.'),
            ])
                <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                    <x-form.input name="help_heading" :value="$texts['help_heading']" :label="__('Section heading')" :placeholder="__('How can we help?')" col="col-span-12 md:col-span-6" />
                </div>
                @can('menu-item.view')
                    <a href="{{ route('admin.menu-item.index') }}#{{ $segment }}_help" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:underline">
                        {{ __('Edit the tiles in Menus') }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endcan
            @endcomponent

            @component('admin.cms.home-page.partials.section', [
                'number' => 3, 'heading' => __('Advice and products'),
                'hint' => __('Three picture cards side by side.'),
                'addRoute' => $addBanner('card'), 'addLabel' => __('Add card'),
            ])
                <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                    <x-form.input name="products_heading" :value="$texts['products_heading']" :label="__('Section heading')" :placeholder="__('Advice and products')" col="col-span-12 md:col-span-6 mb-4" />
                </div>
                @include('admin.cms.home-page.partials.banners', ['banners' => $banners['card'], 'empty' => __('No cards yet — this section is hidden on the website until you add one.')])
            @endcomponent

            @component('admin.cms.home-page.partials.section', [
                'number' => 4, 'heading' => __('Services for every client'),
                'hint' => __('The Individual and Corporate link columns.'),
            ])
                <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                    <x-form.input name="services_heading" :value="$texts['services_heading']" :label="__('Section heading')" :placeholder="__('Services for every client')" col="col-span-12 md:col-span-6" />
                </div>
                @can('menu-item.view')
                    <a href="{{ route('admin.menu-item.index') }}#individual_main" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-accent hover:underline">
                        {{ __('Edit the links in Menus (header menus)') }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endcan
            @endcomponent

            @component('admin.cms.home-page.partials.section', [
                'number' => 5, 'heading' => __('Feature rows'),
                'hint' => __('Large picture-and-text blocks, alternating left and right.'),
                'addRoute' => $addBanner('feature'), 'addLabel' => __('Add feature'),
            ])
                @include('admin.cms.home-page.partials.banners', ['banners' => $banners['feature'], 'empty' => __('No feature rows yet — this section is hidden on the website until you add one.')])
            @endcomponent

            @component('admin.cms.home-page.partials.section', [
                'number' => 6, 'heading' => __('Fraud notice'),
                'hint' => __('The warning box at the bottom of the page.'),
            ])
                <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                    <x-form.input name="fraud_heading" :value="$texts['fraud_heading']" :label="__('Heading')" :placeholder="__('Be aware of fraud')" col="col-span-12 md:col-span-6 mb-4" />
                    <x-form.input name="fraud_link_label" :value="$texts['fraud_link_label']" :label="__('Link text')" :placeholder="__('How to protect yourself')" col="col-span-12 md:col-span-6 mb-4" />
                    <x-form.textarea name="fraud_notice" :value="$texts['fraud_notice']" :label="__('Notice text')" rows="3" col="col-span-12" />
                </div>
            @endcomponent
        </div>

        <p class="mt-4 text-xs text-muted">{{ __('Headings and the fraud notice are shared by the Individual and Corporate home pages. Leave a heading empty to use the default shown in grey.') }}</p>
    </form>
@endsection
