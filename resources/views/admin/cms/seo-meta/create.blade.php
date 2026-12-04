@extends('admin.layout.master')
@section('title', $title ?? __('Create SEO meta'))
@section('content')
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('SEO') => route('admin.seo-meta.index'),
            __('Create') => null,
        ]" />
        <x-back-button :back-route="route('admin.seo-meta.index')" />
    </div>

    <div class="rounded-sm border border-line bg-card p-6">
        <h2 class="mb-5 text-lg font-semibold text-heading">{{ __('Create SEO meta') }}</h2>
        @include('admin.cms.seo-meta.partials.form', ['seoMeta' => null])
    </div>
@endsection
