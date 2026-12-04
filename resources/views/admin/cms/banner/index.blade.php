@extends('admin.layout.master')
@section('title', $title)
@section('content')
    <div class="flex flex-1 flex-col">
        <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <x-breadcrumb :items="[
                __('Dashboard') => route('admin.dashboard'),
                __('Banners') => null,
            ]" />
            <div class="flex items-center gap-2">
                @include('admin.cms.partials.filter-toggle')
                @can('banner.create')
                    <x-add-button :add-route="route('admin.banner.create')" :label="__('New Banner')" />
                @endcan
            </div>
        </div>

        <x-filter-panel>
            <x-filter.select id="position" :label="__('Position')" :options="$positions" />
            <x-filter.select id="segment" :label="__('Segment')" :options="$segments" />
            <x-filter.select id="status" :label="__('Status')" :options="\App\Enums\StatusEnum::options()" />
        </x-filter-panel>

        <div class="overflow-hidden rounded-sm border border-line bg-card">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-sm font-semibold text-heading">{{ __('Banners') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Hero cards, feature rows and product columns on the home and segment pages') }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <div class="dt-dark">
                    {{ $dataTable->table(['id' => 'banner-table', 'class' => 'w-full text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
