@extends('admin.layout.master')
@section('title', $title)
@section('content')
    <div class="mb-4">
        <x-breadcrumb :items="[__('Dashboard') => null]" />
    </div>

    <section class="rounded-sm border border-line bg-card p-6">
        <h2 class="text-xl font-light text-heading">
            {{ __('Welcome, :name', ['name' => auth('admin')->user()->name]) }}
        </h2>
        <p class="mt-2 text-sm text-muted">
            {{ __('The dashboard summary (customers, applications, deposits and unmatched bank transactions) is added in a later phase.') }}
        </p>
    </section>
@endsection
