<?php

namespace App\Http\Controllers;

use App\Support\PublicPages;
use Illuminate\Http\Response;

/**
 * sitemap.xml of the public website. The site has a fixed, small set of pages
 * (App\Support\PublicPages), so it is built on request instead of social-cart's
 * pre-generated sitemap files (which exist for thousands of product pages).
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect(PublicPages::PAGES)
            ->reject(fn (string $pageKey): bool => in_array($pageKey, PublicPages::NOT_INDEXED, true))
            ->keys()
            ->map(fn (string $path): string => '  <url><loc>'.e(url($path)).'</loc></url>')
            ->implode("\n");

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .$urls."\n"
            .'</urlset>'."\n";

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
