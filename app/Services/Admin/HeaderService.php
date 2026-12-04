<?php

namespace App\Services\Admin;

use App\Enums\PageStatusEnum;
use App\Models\Admin;
use App\Repositories\BannerRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\FaqRepository;
use App\Repositories\PageRepository;
use App\Support\AdminPageIndex;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HeaderService
{
    private const PER_GROUP = 5;

    /**
     * The bell: queued work an admin can clear, each item linking to the screen that clears it.
     * Only items the signed-in admin may open are listed.
     *
     * @return array{items: array<int, array{key: string, label: string, hint: string, icon: string, count: int, route: string}>, total: int}
     */
    public function alerts(): array
    {
        $admin = auth('admin')->user();

        $definitions = [
            [
                'key' => 'messages',
                'permission' => 'contact-message.view',
                'label' => __('Contact messages'),
                'hint' => __('waiting for a reply'),
                'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'count' => fn (): int => ContactMessageRepository::countUnhandled(),
                'route' => fn (): string => route('admin.contact-message.index'),
            ],
            [
                'key' => 'draft-pages',
                'permission' => 'page.view',
                'label' => __('Draft pages'),
                'hint' => __('not visible on the website'),
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'count' => fn (): int => PageRepository::countWithStatus(PageStatusEnum::Draft),
                'route' => fn (): string => route('admin.page.index'),
            ],
        ];

        $items = [];

        foreach ($definitions as $definition) {
            if (! $admin?->can($definition['permission'])) {
                continue;
            }

            $count = $definition['count']();

            if ($count > 0) {
                $items[] = [
                    'key' => $definition['key'],
                    'label' => $definition['label'],
                    'hint' => $definition['hint'],
                    'icon' => $definition['icon'],
                    'count' => $count,
                    'route' => $definition['route'](),
                ];
            }
        }

        return ['items' => $items, 'total' => array_sum(array_column($items, 'count'))];
    }

    /**
     * Global search: admin screens first, then records. A group is searched only for an admin
     * who may open that kind of record, so nothing leaks into the dropdown.
     *
     * @return array<int, array{label: string, rows: array<int, array{title: string, meta: string, url: string}>}>
     */
    public function search(Request $request): array
    {
        $term = trim(str_replace(['%', '_'], ['\\%', '\\_'], (string) $request->query('q', '')));
        $admin = auth('admin')->user();

        if (mb_strlen($term) < 2 || ! $admin instanceof Admin) {
            return [];
        }

        $groups = [
            __('Screens') => [null, fn (): array => AdminPageIndex::search($term, $admin, 6)],
            __('Pages') => ['page.update', fn (): array => PageRepository::search($term, self::PER_GROUP)
                ->map(fn ($page): array => ['title' => $page->title, 'meta' => '/'.$page->slug, 'url' => route('admin.page.edit', $page->id)])->all()],
            __('FAQ') => ['faq.update', fn (): array => FaqRepository::search($term, self::PER_GROUP)
                ->map(fn ($faq): array => ['title' => str($faq->question)->limit(60)->toString(), 'meta' => str($faq->category?->value ?? $faq->category)->headline()->toString(), 'url' => route('admin.faq.edit', $faq->id)])->all()],
            __('Banners') => ['banner.update', fn (): array => BannerRepository::search($term, self::PER_GROUP)
                ->map(fn ($banner): array => ['title' => $banner->title, 'meta' => str($banner->position?->value ?? $banner->position)->headline()->toString(), 'url' => route('admin.banner.edit', $banner->id)])->all()],
            __('Contact messages') => ['contact-message.view', fn (): array => ContactMessageRepository::search($term, self::PER_GROUP)
                ->map(fn ($message): array => ['title' => $message->subject ?: $message->name, 'meta' => $message->email, 'url' => route('admin.contact-message.show', $message->id)])->all()],
        ];

        return Collection::make($groups)
            ->map(function (array $group, string $label) use ($admin): array {
                [$permission, $rows] = $group;

                return ['label' => $label, 'rows' => $permission === null || $admin->can($permission) ? $rows() : []];
            })
            ->filter(fn (array $group): bool => $group['rows'] !== [])
            ->values()
            ->all();
    }
}
