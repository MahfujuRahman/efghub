<?php

namespace App\Http\Controllers;

use App\Repositories\BrandingSettingRepository;
use App\Repositories\SeoMetaRepository;
use App\Support\PublicPages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * The Vue SPA shell. The page's title, description and canonical URL are written
 * into the HTML here, from the SEO meta edited in the admin CMS, so search engines
 * see them without running JavaScript. Vue Router updates them while browsing.
 */
class SpaController extends Controller
{
    public function show(Request $request): View
    {
        $branding = BrandingSettingRepository::config();
        $pageKey = PublicPages::keyFor($request->path());
        $seo = $pageKey ? SeoMetaRepository::findByPageKey($pageKey) : null;

        return view('app', [
            'siteName' => $branding['site_name'],
            'favicon' => $branding['favicon']?->url,
            'metaTitle' => $seo?->meta_title ?: $branding['site_name'],
            'metaDescription' => $seo?->meta_description,
            'canonicalUrl' => $seo?->canonical_url ?: ($pageKey ? url($request->path() === '/' ? '/' : '/'.$request->path()) : null),
            'noIndex' => $pageKey === null || in_array($pageKey, PublicPages::NOT_INDEXED, true),
        ]);
    }
}
