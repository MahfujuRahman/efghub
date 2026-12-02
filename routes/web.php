<?php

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

$excludedPrefixes = implode('|', [
    'admin',
    'api',
    'sanctum',
    'up',
    'build',
    'storage',
]);

Route::view('/{any?}', 'app')
    ->where('any', '^(?!(?:'.$excludedPrefixes.')(?:/|$)).*$')
    ->name('spa');
