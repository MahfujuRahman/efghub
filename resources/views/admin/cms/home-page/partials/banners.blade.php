{{-- The banners of one home page section, in display order, with edit / on-off / delete. --}}
@if ($banners->isEmpty())
    <div class="rounded-sm border border-dashed border-line-strong px-4 py-6 text-center text-sm text-muted">
        {{ $empty }}
    </div>
@else
    <ul class="divide-y divide-line rounded-sm border border-line">
        @foreach ($banners as $banner)
            @php($isShared = $banner->segment === \App\Enums\BannerSegmentEnum::Both)
            <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-4 py-3 sm:flex-nowrap">
                <div class="flex h-12 w-16 shrink-0 sm:h-14 sm:w-24 items-center justify-center overflow-hidden rounded-md bg-section ring-1 ring-line">
                    @if ($banner->media?->url)
                        <img src="{{ $banner->media->url }}" alt="" class="h-full w-full object-cover">
                    @else
                        <i class="fas fa-image text-faint" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="min-w-0 flex-1 basis-44">
                    <p class="truncate text-sm font-medium text-heading">{{ $banner->title }}</p>
                    @if ($banner->subtitle)
                        <p class="truncate text-xs text-muted">{{ $banner->subtitle }}</p>
                    @endif
                    <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                        <x-status :status="$banner->status" />
                        @if ($isShared)
                            <span class="rounded-full bg-info/10 px-2.5 py-1 text-[11px] font-semibold leading-tight text-info">{{ __('Both home pages') }}</span>
                        @endif
                        @if ($banner->starts_at || $banner->ends_at)
                            <span class="rounded-full bg-chip px-2.5 py-1 text-[11px] font-medium leading-tight text-muted">
                                <i class="fas fa-clock mr-1 text-[10px]" aria-hidden="true"></i>{{ $banner->starts_at?->format('d M Y') ?? '…' }} – {{ $banner->ends_at?->format('d M Y') ?? '…' }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="ml-auto shrink-0">
                <x-action
                    :can-edit="auth('admin')->user()->can('banner.update')"
                    :can-update="auth('admin')->user()->can('banner.update')"
                    :can-delete="auth('admin')->user()->can('banner.destroy')"
                    :edit-route="route('admin.banner.edit', ['id' => $banner->id, 'back' => 'home-page', 'segment' => $segment])"
                    :status-update-route="route('admin.banner.status.update', $banner->id)"
                    :delete-route="route('admin.banner.delete', $banner->id)"
                    :status="$banner->status === \App\Enums\StatusEnum::Active"
                />
                </div>
            </li>
        @endforeach
    </ul>
@endif
