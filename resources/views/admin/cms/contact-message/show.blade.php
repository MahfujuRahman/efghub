@extends('admin.layout.master')
@section('title', $title ?? __('Contact message'))
@section('content')
    <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Contact messages') => route('admin.contact-message.index'),
            $contactMessage->subject => null,
        ]" />
        <x-back-button :back-route="route('admin.contact-message.index')" />
    </div>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        <article class="rounded-sm border border-line bg-card p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h2 class="text-lg font-semibold text-heading">{{ $contactMessage->subject }}</h2>
                <x-status :status="$contactMessage->isHandled() ? 'handled' : 'open'" />
            </div>
            <p class="mt-1 text-xs text-muted">{{ __('Received :date', ['date' => $contactMessage->created_at?->format('d M Y H:i')]) }}</p>
            {{-- Visitor input: always escaped, line breaks kept. --}}
            <div class="mt-5 whitespace-pre-line border-t border-line pt-5 text-sm leading-6 text-body">{{ $contactMessage->message }}</div>
        </article>

        <aside class="space-y-6">
            <div class="rounded-sm border border-line bg-card p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Sender') }}</h3>
                <dl class="mt-3 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted">{{ __('Name') }}</dt>
                        <dd class="font-medium text-heading">{{ $contactMessage->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('Email') }}</dt>
                        <dd class="break-all font-medium text-heading"><a href="mailto:{{ $contactMessage->email }}" class="hover:underline">{{ $contactMessage->email }}</a></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('Phone') }}</dt>
                        <dd class="font-medium text-heading">{{ $contactMessage->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('IP address') }}</dt>
                        <dd class="font-mono text-xs text-body">{{ $contactMessage->ip_address ?: '—' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-sm border border-line bg-card p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Handling') }}</h3>
                @if ($contactMessage->isHandled())
                    <p class="mt-2 text-sm text-body">
                        {{ __('Handled by :name on :date', ['name' => $contactMessage->handler?->name ?? __('an administrator'), 'date' => $contactMessage->handled_at->format('d M Y H:i')]) }}
                    </p>
                @else
                    <p class="mt-2 text-sm text-muted">{{ __('Not handled yet.') }}</p>
                    @can('contact-message.update')
                        <form action="{{ route('admin.contact-message.mark-handled', $contactMessage->id) }}" method="POST" class="axios_form">
                            @csrf
                            <x-submit-button :label="__('Mark as handled')" class="mt-4 w-full" />
                        </form>
                    @endcan
                @endif
            </div>
        </aside>
    </div>
@endsection
