@extends('admin.layout.master')
@section('title', $title)
@section('content')
    @php
        $admin = auth('admin')->user();
        $toneClasses = [
            'accent' => 'bg-accent/10 text-accent',
            'info' => 'bg-info/10 text-info',
            'success' => 'bg-success/10 text-success',
            'warning' => 'bg-warning/10 text-warning',
        ];
        $columns = [1 => 'sm:grid-cols-1', 2 => 'sm:grid-cols-2', 3 => 'sm:grid-cols-3', 4 => 'sm:grid-cols-2 xl:grid-cols-4'];
        $cardClass = 'bg-card border border-line';
        $thClass = 'px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-faint';
        $viewAll = 'text-xs font-semibold text-accent hover:underline';
    @endphp

    {{-- Greeting --}}
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <x-breadcrumb :items="[__('Dashboard') => null]" />
            <h2 class="mt-3 text-2xl font-semibold tracking-tight text-heading">{{ __('Welcome back, :name', ['name' => $admin->name]) }}</h2>
            <p class="mt-1 text-sm text-muted">{{ now()->translatedFormat('l, j F Y') }} &middot; {{ __('Here is what is happening on the website.') }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('page.create')
                <a href="{{ route('admin.page.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-on-accent transition-colors hover:bg-accent-hover">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    {{ __('New page') }}
                </a>
            @endcan
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-line-strong px-4 py-2.5 text-sm font-medium text-heading transition-colors hover:bg-chip">
                {{ __('View website') }}
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>
    </div>

    @if (count($cards) === 0 && $chart === null && $activities === null && $signIns === null)
        <div class="{{ $cardClass }} px-6 py-14 text-center">
            <p class="text-sm font-semibold text-heading">{{ __('Nothing on the dashboard for your role') }}</p>
            <p class="mt-1 text-sm text-muted">{{ __('Use the menu to open the screens you work with.') }}</p>
        </div>
    @endif

    {{-- Key figures --}}
    @if (count($cards))
        <div class="grid grid-cols-1 gap-4 {{ $columns[count($cards)] }}">
            @foreach ($cards as $card)
                <a href="{{ $card['url'] }}" class="{{ $cardClass }} group block p-5 transition-colors hover:border-line-strong">
                    <div class="flex items-start justify-between">
                        <p class="text-sm font-medium text-muted">{{ $card['label'] }}</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg {{ $toneClasses[$card['tone']] }}" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-semibold tabular-nums tracking-tight text-heading">{{ number_format($card['value']) }}</p>
                    <p class="mt-1 flex items-center justify-between text-xs text-faint">
                        {{ $card['hint'] }}
                        <span class="font-medium text-accent opacity-0 transition-opacity group-hover:opacity-100">{{ __('Open') }} &rarr;</span>
                    </p>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Messages chart + needs attention --}}
    @if ($chart !== null || $alerts['items'])
        <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
            @if ($chart !== null)
                <section class="{{ $cardClass }} p-6 {{ $alerts['items'] ? 'xl:col-span-2' : 'xl:col-span-3' }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-heading">{{ __('Messages received') }}</h3>
                            <p class="mt-0.5 text-xs text-muted">{{ __('Contact form messages, last :days days.', ['days' => count($chart['days'])]) }}</p>
                        </div>
                        <p class="text-right">
                            <span class="block text-2xl font-semibold tabular-nums text-heading">{{ number_format($chart['total']) }}</span>
                            <span class="text-xs text-faint">{{ __('in total') }}</span>
                        </p>
                    </div>

                    @php
                        $bars = count($chart['days']);
                        $slot = 280 / $bars;
                        $barWidth = $slot * 0.62;
                    @endphp
                    <div class="relative mt-5">
                        <svg viewBox="0 0 280 120" preserveAspectRatio="none" class="h-44 w-full text-accent" role="img" aria-label="{{ __('Messages received per day') }}">
                            @foreach ([20, 60, 100] as $gridY)
                                <line x1="0" x2="280" y1="{{ $gridY }}" y2="{{ $gridY }}" stroke="currentColor" class="text-line" stroke-width="1" vector-effect="non-scaling-stroke" stroke-dasharray="3 4"/>
                            @endforeach
                            @foreach ($chart['days'] as $i => $day)
                                @php($height = $day['count'] > 0 ? max(4, $day['share'] * 0.8) : 2)
                                <rect x="{{ round($i * $slot + ($slot - $barWidth) / 2, 2) }}" y="{{ round(100 - $height, 2) }}" width="{{ round($barWidth, 2) }}" height="{{ round($height, 2) }}" rx="2" fill="currentColor" @class(['opacity-25' => $day['count'] === 0])>
                                    <title>{{ $day['label'] }}: {{ trans_choice(':count message|:count messages', $day['count']) }}</title>
                                </rect>
                            @endforeach
                        </svg>
                        @if ($chart['total'] === 0)
                            <p class="pointer-events-none absolute inset-0 flex items-center justify-center text-sm text-muted">{{ __('No messages in this period') }}</p>
                        @endif
                    </div>
                    <div class="mt-2 flex justify-between text-[11px] text-faint">
                        <span>{{ $chart['days'][0]['label'] }}</span>
                        <span>{{ $chart['days'][intdiv($bars, 2)]['label'] }}</span>
                        <span>{{ $chart['days'][$bars - 1]['label'] }}</span>
                    </div>
                </section>
            @endif

            @if ($alerts['items'])
                <section class="{{ $cardClass }} overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line px-5 py-4">
                        <h3 class="text-sm font-semibold text-heading">{{ __('Needs attention') }}</h3>
                        <span class="rounded-full bg-warning/10 px-2 py-0.5 text-xs font-semibold text-warning">{{ $alerts['total'] }}</span>
                    </div>
                    <ul class="divide-y divide-line">
                        @foreach ($alerts['items'] as $item)
                            <li>
                                <a href="{{ $item['route'] }}" class="flex items-center gap-3 px-5 py-4 transition-colors hover:bg-chip">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-chip text-muted" aria-hidden="true">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-medium text-heading">{{ $item['label'] }}</span>
                                        <span class="block text-xs text-muted">{{ $item['hint'] }}</span>
                                    </span>
                                    <span class="text-lg font-semibold tabular-nums text-heading">{{ $item['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    @endif

    {{-- Recent messages + activity --}}
    @if ($canViewMessages || $activities !== null)
        <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
            @if ($canViewMessages)
                <section class="{{ $cardClass }} overflow-hidden {{ $activities !== null ? 'xl:col-span-2' : 'xl:col-span-3' }}">
                    <div class="flex items-center justify-between border-b border-line px-5 py-4">
                        <div>
                            <h3 class="text-sm font-semibold text-heading">{{ __('Recent messages') }}</h3>
                            <p class="mt-0.5 text-xs text-muted">{{ __('The latest enquiries from the website contact form.') }}</p>
                        </div>
                        <a href="{{ route('admin.contact-message.index') }}" class="{{ $viewAll }}">{{ __('View all') }}</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-line">
                                    <th class="{{ $thClass }}">{{ __('From') }}</th>
                                    <th class="{{ $thClass }} hidden sm:table-cell">{{ __('Subject') }}</th>
                                    <th class="{{ $thClass }}">{{ __('Received') }}</th>
                                    <th class="{{ $thClass }} text-right">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @forelse ($recentMessages as $message)
                                    <tr class="transition-colors hover:bg-chip">
                                        <td class="px-5 py-3.5">
                                            <a href="{{ route('admin.contact-message.show', $message->id) }}" class="flex items-center gap-3">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-chip text-xs font-semibold text-muted" aria-hidden="true">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                                                <span class="min-w-0">
                                                    <span class="block truncate font-medium text-heading">{{ $message->name }}</span>
                                                    <span class="block truncate text-xs text-muted">{{ $message->email }}</span>
                                                </span>
                                            </a>
                                        </td>
                                        <td class="hidden max-w-xs truncate px-5 py-3.5 text-body sm:table-cell">{{ $message->subject ?: '—' }}</td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-muted">{{ $message->created_at->diffForHumans() }}</td>
                                        <td class="px-5 py-3.5 text-right"><x-status :status="$message->isHandled() ? 'handled' : 'open'" /></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-5 py-10 text-center text-muted">{{ __('No messages yet.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            @if ($activities !== null)
                <section class="{{ $cardClass }} overflow-hidden {{ $canViewMessages ? '' : 'xl:col-span-3' }}">
                    <div class="border-b border-line px-5 py-4">
                        <h3 class="text-sm font-semibold text-heading">{{ __('Recent activity') }}</h3>
                        <p class="mt-0.5 text-xs text-muted">{{ __('What staff changed in the admin panel.') }}</p>
                    </div>
                    <ul class="divide-y divide-line">
                        @forelse ($activities as $activity)
                            <li class="flex items-start gap-3 px-5 py-3.5">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-chip text-xs font-semibold text-muted" aria-hidden="true">{{ mb_strtoupper(mb_substr($activity['who'], 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="text-sm text-body"><span class="font-medium text-heading">{{ $activity['who'] }}</span> {{ $activity['what'] }}</p>
                                    <p class="text-xs text-faint">{{ $activity['when'] }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-10 text-center text-sm text-muted">{{ __('No activity yet.') }}</li>
                        @endforelse
                    </ul>
                </section>
            @endif
        </div>
    @endif

    {{-- Sign-ins --}}
    @if ($signIns !== null)
        <section class="{{ $cardClass }} mt-6 overflow-hidden">
            <div class="border-b border-line px-5 py-4">
                <h3 class="text-sm font-semibold text-heading">{{ __('Sign-in information') }}</h3>
                <p class="mt-0.5 text-xs text-muted">{{ __('The latest sign-in attempts to the admin panel.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="{{ $thClass }}">{{ __('Email') }}</th>
                            <th class="{{ $thClass }}">{{ __('Result') }}</th>
                            <th class="{{ $thClass }} hidden sm:table-cell">{{ __('IP address') }}</th>
                            <th class="{{ $thClass }} hidden md:table-cell">{{ __('Browser') }}</th>
                            <th class="{{ $thClass }} text-right">{{ __('When') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($signIns as $attempt)
                            <tr class="transition-colors hover:bg-chip">
                                <td class="px-5 py-3.5 font-medium text-heading">{{ $attempt['email'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold', 'bg-success/10 text-success' => $attempt['succeeded'], 'bg-danger/10 text-danger' => ! $attempt['succeeded']])>{{ $attempt['outcome'] }}</span>
                                </td>
                                <td class="hidden px-5 py-3.5 font-mono text-xs text-muted sm:table-cell">{{ $attempt['ip'] }}</td>
                                <td class="hidden px-5 py-3.5 text-muted md:table-cell">{{ $attempt['browser'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right text-muted">{{ $attempt['when'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-muted">{{ __('No sign-ins recorded yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
