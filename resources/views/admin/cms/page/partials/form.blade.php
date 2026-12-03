{{--
    Create / edit a CMS page. $page is null when creating. The website reads a page by its address (slug)
    from /api/v1/pages/<address>; the pages in $websitePages have a fixed place on the website.
    Behaviour (quick-fill, address from title, live address line): resources/js/admin/helpers/cms-page-form.js
--}}
@php
    $site = rtrim((string) config('app.url'), '/');
    $siteHost = preg_replace('#^https?://#', '', $site);
    $apiBase = $site.'/api/v1/pages';
    $isEdit = $page !== null;
    $status = old('status', $page?->status->value ?? \App\Enums\PageStatusEnum::Draft->value);
@endphp

<form action="{{ $isEdit ? route('admin.page.update', $page->id) : route('admin.page.store') }}" method="POST" class="axios_form" data-cms-page-form>
    @csrf
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
        {{-- Writing area --}}
        <div class="overflow-hidden rounded-sm border border-line bg-card">
            <div class="px-6 pt-6">
                <label for="title" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-faint">{{ __('Page title') }} <span class="text-danger" aria-hidden="true">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $page?->title) }}" required maxlength="180"
                       placeholder="{{ __('e.g. Privacy policy') }}" data-page-title aria-describedby="error-title"
                       class="w-full border-0 bg-transparent p-0 text-2xl font-semibold text-heading placeholder:text-faint focus:outline-none focus:ring-0">
                <x-input-error id="error-title" for="title" />

                <div class="mt-4 flex flex-wrap items-center gap-2 rounded-sm border border-line bg-section px-3 py-2">
                    <i class="fas fa-link text-xs text-faint" aria-hidden="true"></i>
                    <label for="slug" class="text-sm text-muted">{{ __('Address') }}</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $page?->slug) }}" maxlength="120"
                           placeholder="{{ __('made-from-the-title') }}" data-page-slug @if ($isEdit) data-slug-touched="1" @endif aria-describedby="error-slug"
                           class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm font-semibold text-heading placeholder:text-faint focus:outline-none focus:ring-0">
                </div>
                <x-input-error id="error-slug" for="slug" />
                <p class="mt-1.5 text-[11px] text-faint" data-page-live>
                    {{ __('The website reads it from') }} <span class="font-mono text-muted" data-page-url>{{ $apiBase }}{{ $isEdit ? '/'.$page->slug : '/…' }}</span>
                </p>
            </div>

            <div class="mt-5 border-t border-line p-4">
                <x-form.textarea name="content" text-area-id="pageContent" :value="old('content', $page?->content)" :placeholder="__('Write the page. Use headings for each section; links and lists are kept on the website.')" :quill="true" toolbar="page" col="col-span-12" />
            </div>
        </div>

        {{-- Side panel --}}
        <aside class="space-y-6 xl:sticky xl:top-20">
            <div class="rounded-sm border border-line bg-card p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Publish') }}</h3>
                <div class="mt-3 space-y-2" role="radiogroup" aria-label="{{ __('Status') }}">
                    @foreach (['draft' => [__('Draft'), __('Only admins can see it.')], 'published' => [__('Published'), __('Anyone can read it on the website.')]] as $value => [$label, $hint])
                        <label class="flex cursor-pointer items-start gap-3 rounded-sm border border-line px-3 py-2.5 has-[:checked]:border-accent has-[:checked]:bg-section">
                            <input type="radio" name="status" value="{{ $value }}" @checked($status === $value) class="mt-1 accent-[var(--bk-accent)]">
                            <span><span class="block text-sm font-semibold text-heading">{{ $label }}</span><span class="block text-xs text-muted">{{ $hint }}</span></span>
                        </label>
                    @endforeach
                </div>
                <x-input-error id="error-status" for="status" />
                <x-submit-button :label="$isEdit ? __('Save changes') : __('Create page')" class="mt-4 w-full" />
            </div>

            <div class="rounded-sm border border-line bg-card p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Website pages') }}</h3>
                <p class="mt-1 text-xs text-muted">{{ __('These pages have a fixed place on the website. Use the address shown so the website finds them.') }}</p>
                <ul class="mt-4 space-y-2">
                    @foreach ($websitePages as $known)
                        @php
                            $mine = $isEdit && $known['page']?->id === $page->id;
                            $isPublished = $known['page']?->status === \App\Enums\PageStatusEnum::Published;
                        @endphp
                        <li @class(['flex items-center justify-between gap-3 rounded-sm border px-3 py-2.5', 'border-accent' => $mine, 'border-line' => ! $mine])>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-heading">{{ __($known['title']) }}</p>
                                <p class="font-mono text-[11px] text-faint">{{ $siteHost }}{{ $known['path'] }} · {{ $known['slugs'][0] }}</p>
                            </div>
                            @if ($known['page'])
                                @if ($mine)
                                    <span class="shrink-0 text-[11px] font-semibold text-muted">{{ __('This page') }}</span>
                                @else
                                    <a href="{{ route('admin.page.edit', $known['page']->id) }}" @class(['inline-flex shrink-0 items-center gap-1 text-[11px] font-semibold', 'text-success' => $isPublished, 'text-warning' => ! $isPublished])>
                                        <i class="fas {{ $isPublished ? 'fa-circle-check' : 'fa-pen' }} text-[10px]" aria-hidden="true"></i>{{ $isPublished ? __('Live · edit') : __('Draft · edit') }}
                                    </a>
                                @endif
                            @elseif (! $isEdit)
                                <button type="button" data-page-preset data-title="{{ __($known['title']) }}" data-slug="{{ $known['slugs'][0] }}"
                                        class="shrink-0 cursor-pointer rounded-sm border border-line px-2.5 py-1 text-[11px] font-semibold text-heading hover:bg-hover">{{ __('Use') }}</button>
                            @else
                                <span class="shrink-0 text-[11px] text-faint">{{ __('Not made yet') }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</form>
