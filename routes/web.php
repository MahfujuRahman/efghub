<?php

use App\Http\Controllers\ManifestController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Vue SPA (public website + customer portal)
|--------------------------------------------------------------------------
|
| Every GET request that is not for the admin portal, the API, Sanctum, the
| health check or static files gets the SPA shell; Vue Router takes it from
| there. This file is registered last (see bootstrap/app.php), so this
| catch-all must stay the final route.
|
*/

Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/manifest.webmanifest', [ManifestController::class, 'show'])->name('manifest');

$excludedPrefixes = implode('|', [
    'admin',
    'api',
    'sanctum',
    'up',
    'build',
    'storage',
]);

Route::get('/{any?}', [SpaController::class, 'show'])
    ->where('any', '^(?!(?:'.$excludedPrefixes.')(?:/|$)).*$')
    ->name('spa');
