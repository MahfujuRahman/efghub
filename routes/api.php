<?php

use App\Http\Controllers\Api\V1\CmsController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\MetaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer API (/api/v1)
|--------------------------------------------------------------------------
|
| Used by the Vue SPA (website and customer portal) with Sanctum's
| session-cookie authentication. Admin accounts never authenticate here:
| Sanctum only checks the customer `web` guard.
|
*/

// --- Open without login: the public website content (docs/api/cms.md) ---
Route::middleware('throttle:api')->as('api.v1.')->group(function (): void {
    Route::controller(MetaController::class)->group(function (): void {
        Route::get('/branding', 'branding')->name('branding');
        Route::get('/settings/general', 'general')->name('settings.general');
    });

    Route::controller(CmsController::class)->group(function (): void {
        Route::get('/pages/{slug}', 'page')->name('pages.show');
        Route::get('/faqs', 'faqs')->name('faqs.index');
        Route::get('/banners', 'banners')->name('banners.index');
        Route::get('/menus', 'menus')->name('menus.index');
        Route::get('/seo-meta/{pageKey}', 'seoMeta')->name('seo-meta.show');
        Route::post('/contact', 'contact')->middleware('throttle:contact')->name('contact.store');
    });
});

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function (): void {
    Route::controller(MeController::class)->group(function (): void {
        Route::get('/me', 'show')->name('api.v1.me');
    });
});
