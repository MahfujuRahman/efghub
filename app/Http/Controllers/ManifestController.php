<?php

namespace App\Http\Controllers;

use App\Repositories\BrandingSettingRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/**
 * Web app manifest of the installable website (PWA, SPEC §3). The name comes from
 * Admin → Settings → Branding. Icons are the placeholder set in public/icons until
 * the client's logo is ready (decision D1).
 */
class ManifestController extends Controller
{
    public function show(): JsonResponse
    {
        $siteName = BrandingSettingRepository::config()['site_name'];

        return response()->json([
            'name' => $siteName,
            'short_name' => Str::limit($siteName, 12, ''),
            'description' => $siteName,
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#ffffff',
            'theme_color' => '#0b2545',
            'icons' => [
                ['src' => asset('icons/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => asset('icons/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => asset('icons/icon-maskable-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }
}
