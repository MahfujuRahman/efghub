@extends('admin.layout.master')
@section('title', $title ?? __('Edit FAQ'))
@section('content')
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('FAQs') => route('admin.faq.index'),
            __('Edit') => null,
        ]" />
        <x-back-button :back-route="route('admin.faq.index')" />
    </div>

    <div class="rounded-sm border border-line bg-card p-6">
        <h2 class="mb-5 text-lg font-semibold text-heading">{{ __('Edit FAQ') }}</h2>
        @include('admin.cms.faq.partials.form', ['faq' => $faq])
    </div>
@endsection
