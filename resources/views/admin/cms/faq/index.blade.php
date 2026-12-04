@extends('admin.layout.master')
@section('title', $title)
@section('content')
    <div class="flex flex-1 flex-col">
        <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <x-breadcrumb :items="[
                __('Dashboard') => route('admin.dashboard'),
                __('FAQs') => null,
            ]" />
            <div class="flex items-center gap-2">
                @include('admin.cms.partials.filter-toggle')
                @can('faq.create')
                    <x-add-button :add-route="route('admin.faq.create')" :label="__('New FAQ')" />
                @endcan
            </div>
        </div>

        <x-filter-panel>
            <x-filter.select id="category" :label="__('Category')" :options="$categories" />
            <x-filter.select id="status" :label="__('Status')" :options="\App\Enums\StatusEnum::options()" />
        </x-filter-panel>

        <div class="overflow-hidden rounded-sm border border-line bg-card">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-sm font-semibold text-heading">{{ __('Frequently Asked Questions') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Grouped on the website as Individual, Corporate, Security and Deposits') }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <div class="dt-dark">
                    {{ $dataTable->table(['id' => 'faq-table', 'class' => 'w-full text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
