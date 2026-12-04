<?php

namespace App\Support;

use App\Models\Admin;
use Illuminate\Support\Str;

/**
 * The admin screens the header search can jump to (same names as the sidebar), with extra
 * words people type for them. A screen is offered only to admins who may open it.
 */
final class AdminPageIndex
{
    /** route name => [title, section, extra search words] */
    private const PAGES = [
        'admin.dashboard' => ['Dashboard', 'Overview', 'home stats overview'],
        'admin.home-page.index' => ['Home page', 'Website', 'hero banner cards feature headings fraud notice'],
        'admin.menu-item.index' => ['Menus', 'Website', 'navigation header footer links help tiles'],
        'admin.page.index' => ['Pages', 'Website', 'about terms privacy security content'],
        'admin.banner.index' => ['Banners', 'Website', 'hero home images feature'],
        'admin.faq.index' => ['FAQ', 'Website', 'questions answers help'],
        'admin.seo-meta.index' => ['SEO', 'Website', 'meta title description search google'],
        'admin.contact-message.index' => ['Contact messages', 'Website', 'enquiries inbox support form'],
        'admin.branding.index' => ['Branding', 'Settings', 'logo favicon site name'],
        'admin.general-setting.index' => ['General settings', 'Settings', 'contact phone email address fraud footer headings social'],
    ];

    /**
     * @return array<int, array{title: string, meta: string, url: string}>
     */
    public static function search(string $term, Admin $admin, int $limit): array
    {
        $needle = Str::lower($term);
        $matches = [];

        foreach (self::PAGES as $route => [$title, $section, $words]) {
            $permission = AdminPermissions::forRoute($route);

            if ($permission !== null && ! $admin->can($permission)) {
                continue;
            }

            if (! str_contains(Str::lower("{$title} {$section} {$words}"), $needle)) {
                continue;
            }

            $matches[] = ['title' => __($title), 'meta' => __($section), 'url' => route($route)];

            if (count($matches) === $limit) {
                break;
            }
        }

        return $matches;
    }
}
