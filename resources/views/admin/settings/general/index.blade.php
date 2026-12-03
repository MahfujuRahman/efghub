@extends('admin.layout.master')
@section('title', $title ?? __('General Settings'))
@section('content')
    <div class="mb-4">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('General Settings') => null,
        ]" />
    </div>

    <form action="{{ route('admin.general-setting.update') }}" method="POST" class="axios_form">
        <fieldset class="contents space-y-6" @cannot('general-setting.update') disabled @endcannot>
        @cannot('general-setting.update')
            <div class="rounded-sm border border-warning/30 bg-warning/10 px-4 py-3 text-sm text-warning">{{ __('You can view these settings, but you do not have permission to change them.') }}</div>
        @endcannot

        @csrf

        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-semibold text-heading">{{ __('General Settings') }}</h2>
                <p class="mt-0.5 text-sm text-muted">{{ __('Contact and company details shown in the website header, footer and contact page.') }}</p>
            </div>
            @can('general-setting.update')
                <x-submit-button :label="__('Save Changes')" />
            @endcan
        </div>

        <div class="rounded-sm border border-line bg-card p-6">
            <h3 class="mb-5 text-sm font-semibold text-heading">{{ __('Contact') }}</h3>
            <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                <x-form.input name="contact_email" type="email" :value="$general['contact_email']" :label="__('Contact email')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="contact_phone" :value="$general['contact_phone']" :label="__('Contact phone')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="address" :value="$general['address']" :label="__('Office address')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="office_hours" :value="$general['office_hours']" :label="__('Office hours')" :placeholder="__('e.g. Mon–Fri 09:00–17:00')" col="col-span-12 md:col-span-6 mb-4" />
            </div>
        </div>

        <div class="rounded-sm border border-line bg-card p-6">
            <h3 class="mb-5 text-sm font-semibold text-heading">{{ __('Company') }}</h3>
            <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                <x-form.textarea name="company_disclosure" :value="$general['company_disclosure']" :label="__('Company disclosure')" rows="4" col="col-span-12" />
                <p class="col-span-12 -mt-3 mb-4 text-xs text-muted">{{ __('Legal name and what the company is, shown in the website footer. Do not present the company as a licensed bank unless it is one.') }}</p>
                <x-form.textarea name="fraud_notice" :value="$general['fraud_notice']" :label="__('Fraud notice')" rows="3" col="col-span-12" />
                <p class="col-span-12 -mt-3 text-xs text-muted">{{ __('Plain text, shown in the fraud notice on the website home page.') }}</p>
            </div>
        </div>

        <div class="rounded-sm border border-line bg-card p-6">
            <h3 class="mb-5 text-sm font-semibold text-heading">{{ __('Social links') }}</h3>
            <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                <x-form.input name="social_links[linkedin]" type="url" :value="$general['social_links']['linkedin']" :label="__('LinkedIn')" :placeholder="__('https://…')" col="col-span-12 md:col-span-4 mb-4" />
                <x-form.input name="social_links[x]" type="url" :value="$general['social_links']['x']" :label="__('X')" :placeholder="__('https://…')" col="col-span-12 md:col-span-4 mb-4" />
                <x-form.input name="social_links[facebook]" type="url" :value="$general['social_links']['facebook']" :label="__('Facebook')" :placeholder="__('https://…')" col="col-span-12 md:col-span-4 mb-4" />
            </div>
        </div>
        </fieldset>
    </form>
@endsection
