@extends('admin.layout.master')
@section('title', $title)
@section('content')
    <div class="flex flex-1 flex-col">
        <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <x-breadcrumb :items="[
                __('Dashboard') => route('admin.dashboard'),
                __('Contact messages') => null,
            ]" />
            @include('admin.cms.partials.filter-toggle')
        </div>

        <x-filter-panel>
            <x-filter.select id="handled" :label="__('Status')" :options="['open' => __('Open'), 'handled' => __('Handled')]" />
        </x-filter-panel>

        <div class="overflow-hidden rounded-sm border border-line bg-card">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-sm font-semibold text-heading">{{ __('Contact messages') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Messages sent through the website contact form') }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <div class="dt-dark">
                    {{ $dataTable->table(['id' => 'contact-message-table', 'class' => 'w-full text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
