@extends('admin.layout.master')
@section('title', $title ?? __('Branding'))
@section('content')
    <div class="mb-4">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Branding') => null,
        ]" />
    </div>

    @include('admin.settings.branding._form')
@endsection
