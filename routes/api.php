<?php

use App\Http\Controllers\Api\V1\MeController;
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

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function (): void {
    Route::controller(MeController::class)->group(function (): void {
        Route::get('/me', 'show')->name('api.v1.me');
    });
});
