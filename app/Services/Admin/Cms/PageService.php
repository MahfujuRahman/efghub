<?php

namespace App\Services\Admin\Cms;

use App\Enums\PageStatusEnum;
use App\Repositories\PageRepository;
use App\Support\SafeHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PageService
{
    /**
     * The pages the website has a fixed place for, with the page already made for each (if any).
     * The website looks the page up by these addresses (docs/api/cms.md, Phase 03 page list).
     *
     * @return list<array{key: string, title: string, path: string, slugs: list<string>, page: ?Model}>
     */
    public function websitePages(): array
    {
        $known = [
            ['key' => 'about', 'title' => 'About the company', 'path' => '/about', 'slugs' => ['about']],
            ['key' => 'individual-services', 'title' => 'Individual services', 'path' => '/individual/services', 'slugs' => ['individual-services']],
            ['key' => 'corporate-services', 'title' => 'Corporate services', 'path' => '/corporate/services', 'slugs' => ['corporate-services']],
            ['key' => 'individual-open-account', 'title' => 'How to open an account — Individual', 'path' => '/individual/open-account', 'slugs' => ['individual-open-account']],
            ['key' => 'corporate-open-account', 'title' => 'How to open an account — Corporate', 'path' => '/corporate/open-account', 'slugs' => ['corporate-open-account']],
            ['key' => 'security', 'title' => 'Security', 'path' => '/security', 'slugs' => ['security']],
            ['key' => 'privacy', 'title' => 'Privacy policy', 'path' => '/privacy', 'slugs' => ['privacy']],
            ['key' => 'terms', 'title' => 'Terms and conditions', 'path' => '/terms', 'slugs' => ['terms']],
            ['key' => 'install-app', 'title' => 'Install the app', 'path' => '/install', 'slugs' => ['install-app']],
        ];
        $pages = PageRepository::findBySlugs(array_merge(...array_column($known, 'slugs')));

        return array_map(function (array $item) use ($pages): array {
            $item['page'] = collect($item['slugs'])->map(fn (string $slug): ?Model => $pages->get($slug))->filter()->first();

            return $item;
        }, $known);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function store(Request $request): array
    {
        try {
            $page = DB::transaction(fn (): Model => PageRepository::create([
                'title' => $request->title,
                'slug' => $this->uniqueSlug($request->slug, $request->title),
                'content' => SafeHtml::clean($request->content),
                'status' => $request->status ?? PageStatusEnum::Draft->value,
                'created_by' => auth('admin')->id(),
                'updated_by' => auth('admin')->id(),
            ]));

            return ['type' => 'created', 'flashType' => 'success', 'message' => __('Page created successfully'), 'route' => route('admin.page.index'), 'data' => $page, 'delay' => 1000];
        } catch (Throwable $e) {
            report($e);

            return ['type' => 'error', 'flashType' => 'error', 'message' => __('Something went wrong. Please try again.'), 'route' => '', 'data' => null, 'delay' => 3000];
        }
    }

    public function find(int $id): Model
    {
        return PageRepository::findOrFail($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request, int $id): array
    {
        $page = PageRepository::findOrFail($id);

        try {
            $page = DB::transaction(fn (): Model => PageRepository::update($page, [
                'title' => $request->title,
                'slug' => $this->uniqueSlug($request->slug, $request->title, $page->id),
                'content' => SafeHtml::clean($request->content),
                'status' => $request->status ?? $page->status,
                'updated_by' => auth('admin')->id(),
            ]));

            return ['type' => 'updated', 'flashType' => 'success', 'message' => __('Page updated successfully'), 'route' => route('admin.page.index'), 'data' => $page, 'delay' => 1000];
        } catch (Throwable $e) {
            report($e);

            return ['type' => 'error', 'flashType' => 'error', 'message' => __('Something went wrong. Please try again.'), 'route' => '', 'data' => null, 'delay' => 3000];
        }
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function changeStatus(int $id): array
    {
        $page = PageRepository::findOrFail($id);

        PageRepository::update($page, [
            'status' => $page->status === PageStatusEnum::Published ? PageStatusEnum::Draft : PageStatusEnum::Published,
            'updated_by' => auth('admin')->id(),
        ]);

        return ['type' => 'change', 'flashType' => 'success', 'message' => __('Page status changed successfully'), 'route' => '', 'data' => null, 'delay' => 1000];
    }

    public function destroy(int $id): void
    {
        PageRepository::findOrFail($id)->delete();
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title);
        $candidate = $base !== '' ? $base : Str::slug(Str::random(8));
        $counter = 1;

        while (PageRepository::slugExists($candidate, $ignoreId)) {
            $candidate = $base.'-'.$counter++;
        }

        return $candidate;
    }
}
