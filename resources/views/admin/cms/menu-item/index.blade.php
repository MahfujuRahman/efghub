@extends('admin.layout.master')
@section('title', $title ?? __('Menus'))
@section('content')
    <div class="mb-4">
        <x-breadcrumb :items="[
            __('Dashboard') => route('admin.dashboard'),
            __('Menus') => null,
        ]" />
    </div>

    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-semibold text-heading">{{ __('Menus') }}</h2>
            <p class="mt-0.5 text-sm text-muted">{{ __('Every link on the website, grouped by where it appears. Switch a link off to hide it; an empty group is hidden on the website.') }}</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-2 self-start rounded-sm border border-line bg-card px-4 py-2.5 text-sm font-medium text-body transition-colors hover:bg-chip sm:self-auto">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            {{ __('Preview') }}
        </a>
    </div>

    <div class="space-y-5">
        @foreach ($sections as $index => $section)
            @php($location = $section['location'])
            @component('admin.cms.home-page.partials.section', [
                'sectionId' => $location->value,
                'number' => $index + 1,
                'heading' => $location->label(),
                'hint' => $location->hint(),
                'addRoute' => route('admin.menu-item.create', ['location' => $location->value]),
                'addLabel' => __('Add link'),
                'addPermission' => 'menu-item.create',
            ])
                @if ($section['items']->isEmpty())
                    <div class="rounded-sm border border-dashed border-line-strong px-4 py-6 text-center text-sm text-muted">
                        {{ __('No links — this menu is hidden on the website.') }}
                    </div>
                @else
                    <ul class="divide-y divide-line rounded-sm border border-line">
                        @foreach ($section['items'] as $item)
                            <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-4 py-3 sm:flex-nowrap">
                                @if ($location->hasIcon())
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent/10 text-[11px] font-semibold text-accent" title="{{ __('Icon: :icon', ['icon' => $item->icon]) }}">
                                        {{ mb_strtoupper(mb_substr((string) $item->icon, 0, 2)) }}
                                    </span>
                                @endif
                                <div class="min-w-0 flex-1 basis-44">
                                    <p class="truncate text-sm font-medium text-heading">{{ $item->label }}</p>
                                    <p class="truncate text-xs text-muted">{{ $item->url }}</p>
                                </div>
                                <div class="ml-auto flex shrink-0 items-center gap-3">
                                <x-status :status="$item->status" />
                                <x-action
                                    :can-edit="auth('admin')->user()->can('menu-item.update')"
                                    :can-update="auth('admin')->user()->can('menu-item.update')"
                                    :can-delete="auth('admin')->user()->can('menu-item.destroy')"
                                    :edit-route="route('admin.menu-item.edit', $item->id)"
                                    :status-update-route="route('admin.menu-item.status.update', $item->id)"
                                    :delete-route="route('admin.menu-item.delete', $item->id)"
                                    :status="$item->status === \App\Enums\StatusEnum::Active"
                                />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @endcomponent
        @endforeach
    </div>
@endsection
