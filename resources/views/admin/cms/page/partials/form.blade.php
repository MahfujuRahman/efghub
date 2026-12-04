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
    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        {{-- Writing area --}}
        <div class="space-y-6">
            <div class="bg-card border border-line p-6">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="title" class="mb-1.5 block text-sm font-medium text-heading">{{ __('Page title') }} <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $page?->title) }}" required maxlength="180"
                               placeholder="{{ __('e.g. Privacy policy') }}" data-page-title aria-describedby="error-title"
                               class="block w-full rounded-md border border-line-strong bg-field px-3 py-2.5 text-sm text-heading placeholder:text-faint focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25">
                        <x-input-error id="error-title" for="title" />
                    </div>
                    <div>
                        <label for="slug" class="mb-1.5 block text-sm font-medium text-heading">{{ __('Address') }}</label>
                        <div class="flex rounded-md border border-line-strong bg-field focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/25">
                            <span class="flex items-center rounded-l-md border-r border-line bg-section px-3 text-sm text-muted">/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $page?->slug) }}" maxlength="120"
                                   placeholder="{{ __('made-from-the-title') }}" data-page-slug @if ($isEdit) data-slug-touched="1" @endif aria-describedby="error-slug"
                                   class="min-w-0 flex-1 rounded-r-md border-0 bg-transparent px-3 py-2.5 text-sm text-heading placeholder:text-faint focus:outline-none focus:ring-0">
                        </div>
                        <x-input-error id="error-slug" for="slug" />
                    </div>
                </div>
                <p class="mt-3 text-xs text-faint" data-page-live>
                    {{ __('The website reads this page from') }} <span class="font-mono text-muted" data-page-url>{{ $apiBase }}{{ $isEdit ? '/'.$page->slug : '/…' }}</span>
                </p>
            </div>

            <div class="bg-card border border-line p-6">
                <h3 class="mb-3 text-sm font-medium text-heading">{{ __('Content') }}</h3>
                <x-form.textarea name="content" text-area-id="pageContent" :value="old('content', $page?->content)" :placeholder="__('Write the page. Use headings for each section; links and lists are kept on the website.')" :quill="true" toolbar="page" col="col-span-12" />
            </div>
        </div>

        {{-- Side panel --}}
        <aside class="space-y-6 xl:sticky xl:top-20">
            <div class="bg-card border border-line p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Publish') }}</h3>
                <div class="mt-3 grid grid-cols-2 gap-2" role="radiogroup" aria-label="{{ __('Status') }}">
                    @foreach (['draft' => __('Draft'), 'published' => __('Published')] as $value => $label)
                        <label class="flex cursor-pointer items-center justify-center rounded-md border border-line px-3 py-2 text-sm font-medium text-muted has-[:checked]:border-accent has-[:checked]:bg-accent/10 has-[:checked]:text-accent">
                            <input type="radio" name="status" value="{{ $value }}" @checked($status === $value) class="sr-only">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-muted">{{ __('Draft pages are only visible to admins.') }}</p>
                <x-input-error id="error-status" for="status" />
                <x-submit-button :label="$isEdit ? __('Save changes') : __('Create page')" class="mt-4 w-full" />
            </div>

            <div class="bg-card border border-line p-5">
                <h3 class="text-sm font-semibold text-heading">{{ __('Website pages') }}</h3>
                <p class="mt-1 text-xs text-muted">{{ __('Pages with a fixed place on the website.') }}</p>
                <ul class="mt-3 divide-y divide-line">
                    @foreach ($websitePages as $known)
                        @php
                            $mine = $isEdit && $known['page']?->id === $page->id;
                            $isPublished = $known['page']?->status === \App\Enums\PageStatusEnum::Published;
                        @endphp
                        <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span @class(['h-2 w-2 shrink-0 rounded-full', 'bg-success' => $known['page'] && $isPublished, 'bg-warning' => $known['page'] && ! $isPublished, 'bg-line-strong' => ! $known['page']]) aria-hidden="true"></span>
                                <span @class(['truncate text-sm', 'font-semibold text-heading' => $mine, 'text-body' => ! $mine])>{{ __($known['title']) }}</span>
                            </div>
                            @if ($known['page'])
                                @if ($mine)
                                    <span class="shrink-0 text-xs text-faint">{{ __('Editing') }}</span>
                                @else
                                    <a href="{{ route('admin.page.edit', $known['page']->id) }}" class="shrink-0 text-xs font-medium text-accent hover:underline">{{ __('Edit') }}</a>
                                @endif
                            @elseif (! $isEdit)
                                <button type="button" data-page-preset data-title="{{ __($known['title']) }}" data-slug="{{ $known['slugs'][0] }}"
                                        class="shrink-0 cursor-pointer rounded-md border border-line px-2.5 py-1 text-xs font-medium text-heading hover:bg-chip">{{ __('Use') }}</button>
                            @else
                                <span class="shrink-0 text-xs text-faint">{{ __('Not made yet') }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</form>
