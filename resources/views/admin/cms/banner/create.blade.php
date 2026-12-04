@extends('admin.layout.master')
@section('title', $title ?? __('Create Banner'))
@section('content')
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        @php($backRoute = request()->query('back') === 'home-page' ? route('admin.home-page.index', array_filter(['segment' => request()->query('segment')])) : route('admin.banner.index'))
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            (request()->query('back') === 'home-page' ? __('Home page') : __('Banners')) => $backRoute,
            __('Create') => null,
        ]" />
        <x-back-button :back-route="$backRoute" />
    </div>

    <div class="rounded-sm border border-line bg-card p-6">
        <h2 class="mb-5 text-lg font-semibold text-heading">{{ __('Create Banner') }}</h2>
        @include('admin.cms.banner.partials.form', ['banner' => null])
    </div>
@endsection
