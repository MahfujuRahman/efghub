@extends('admin.layout.master')
@section('title', $title)
@section('content')
    <div class="flex flex-1 flex-col">
        <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <x-breadcrumb :items="[
                __('Dashboard') => route('admin.dashboard'),
                __('SEO') => null,
            ]" />
            @can('seo-meta.create')
                <x-add-button :add-route="route('admin.seo-meta.create')" :label="__('New SEO meta')" />
            @endcan
        </div>

        <div class="overflow-hidden rounded-sm border border-line bg-card">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-sm font-semibold text-heading">{{ __('SEO meta per website page') }}</h2>
                <p class="mt-0.5 text-xs text-muted">{{ __('Title, description and canonical address search engines see for each public page (home, individual, corporate, about, contact, faq, …)') }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <div class="dt-dark">
                    {{ $dataTable->table(['id' => 'seo-meta-table', 'class' => 'w-full text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
