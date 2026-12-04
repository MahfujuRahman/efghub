<?php

namespace App\Services\Api\V1;

use App\Enums\MenuLocationEnum;
use App\Repositories\BannerRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\FaqRepository;
use App\Repositories\MenuItemRepository;
use App\Repositories\PageRepository;
use App\Repositories\SeoMetaRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Public read-only CMS content for the Vue SPA — pages, FAQs, banners and SEO
 * meta — plus the contact form. No auth required (this is website content,
 * not customer data); only published/active/live rows are ever visible here.
 */
class CmsService
{
    public function page(string $slug): ?Model
    {
        return PageRepository::findPublishedBySlug($slug);
    }

    public function faqs(Request $request): Collection
    {
        return FaqRepository::activeList($this->queryString($request, 'category'));
    }

    public function banners(Request $request): Collection
    {
        return BannerRepository::liveList($this->queryString($request, 'position'), $this->queryString($request, 'segment'));
    }

    /**
     * Active menu links grouped by location; every location is present, empty when it has no links.
     *
     * @return array<string, array<int, array{label: string, url: string, icon: ?string}>>
     */
    public function menus(): array
    {
        $menus = array_fill_keys(MenuLocationEnum::getValuesForMigration(), []);

        foreach (MenuItemRepository::activeList() as $item) {
            $menus[$item->location->value][] = ['label' => $item->label, 'url' => $item->url, 'icon' => $item->icon];
        }

        return $menus;
    }

    public function seoMeta(string $pageKey): ?Model
    {
        return SeoMetaRepository::findByPageKey($pageKey);
    }

    public function storeContactMessage(Request $request): Model
    {
        return ContactMessageRepository::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip_address' => $request->ip(),
        ]);
    }

    /** A plain text query value, or null (an array like ?position[]=x is ignored, not a 500). */
    private function queryString(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && $value !== '' ? $value : null;
    }
}
