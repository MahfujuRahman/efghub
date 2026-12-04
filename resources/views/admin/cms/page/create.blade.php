@extends('admin.layout.master')
@section('title', $title ?? __('Create Page'))
@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Pages') => route('admin.page.index'),
            __('Create') => null,
        ]" />
        <x-back-button :back-route="route('admin.page.index')" />
    </div>

    @include('admin.cms.page.partials.form', ['page' => null])
@endsection
