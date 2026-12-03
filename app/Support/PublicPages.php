<?php

namespace App\Support;

/**
 * The public website pages (Phase 03 sitemap), as path => page key. The page key
 * matches the Vue route name and the SEO meta `page_key` edited in the admin CMS.
 * Used for server-side meta tags in the SPA shell and for sitemap.xml.
 */
final class PublicPages
{
    public const PAGES = [
        '/' => 'home',
        '/individual' => 'individual',
        '/corporate' => 'corporate',
        '/individual/services' => 'individual-services',
        '/corporate/services' => 'corporate-services',
        '/individual/open-account' => 'individual-open-account',
        '/corporate/open-account' => 'corporate-open-account',
        '/about' => 'about',
        '/contact' => 'contact',
        '/faq' => 'faq',
        '/security' => 'security',
        '/privacy' => 'privacy',
        '/terms' => 'terms',
        '/install' => 'install',
        '/apply' => 'apply',
    ];

    /** Pages search engines should not list (entry points, not content). */
    public const NOT_INDEXED = ['apply'];

    public static function keyFor(string $path): ?string
    {
        $path = '/'.trim($path, '/');

        return self::PAGES[$path] ?? null;
    }
}
