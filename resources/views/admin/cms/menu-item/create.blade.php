@extends('admin.layout.master')
@section('title', $title ?? __('Add Link'))
@section('content')
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Menus') => route('admin.menu-item.index'),
            __('Create') => null,
        ]" />
        <x-back-button :back-route="route('admin.menu-item.index')" />
    </div>

    <div class="rounded-sm border border-line bg-card p-6">
        <h2 class="mb-5 text-lg font-semibold text-heading">{{ __('Add Link') }}</h2>
        @include('admin.cms.menu-item.partials.form', ['item' => null])
    </div>
@endsection
