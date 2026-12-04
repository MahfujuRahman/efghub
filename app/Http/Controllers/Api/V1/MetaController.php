<?php

namespace App\Http\Controllers\Api\V1;

use App\Repositories\BrandingSettingRepository;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Http\JsonResponse;

class MetaController extends ApiController
{
    /**
     * Public website branding — the site name, logo and favicon an admin
     * configured (Admin → Settings → Branding). Either URL is null when
     * nothing's been uploaded, so the SPA falls back to its own built-in
     * default rather than rendering a broken image.
     */
    public function branding(): JsonResponse
    {
        $branding = BrandingSettingRepository::config();

        return $this->respondOk([
            'site_name' => $branding['site_name'],
            'logo_url' => $branding['logo']?->url,
            'favicon_url' => $branding['favicon']?->url,
        ]);
    }

    /**
     * Public contact and company details for the header, footer and contact
     * page (Admin → Settings → General).
     */
    public function general(): JsonResponse
    {
        return $this->respondOk(GeneralSettingRepository::config());
    }
}
