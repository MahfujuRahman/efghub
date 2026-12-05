<?php

use App\Http\Controllers\Api\V1\ApplicationController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\PasswordResetController;
use App\Http\Controllers\Api\V1\Auth\RegistrationController;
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

// --- Sign-up, login and forgot password (docs/api/auth.md): strict IP-keyed limit ---
Route::middleware('throttle:auth')->prefix('auth')->as('api.v1.auth.')->group(function (): void {
    Route::controller(RegistrationController::class)->prefix('register')->as('register.')->group(function (): void {
        Route::post('/send-code', 'sendCode')->name('send-code');
        Route::post('/verify-code', 'verifyCode')->name('verify-code');
        Route::post('/', 'register')->name('store');
    });

    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::controller(PasswordResetController::class)->prefix('password')->as('password.')->group(function (): void {
        Route::post('/forgot', 'forgot')->name('forgot');
        Route::post('/verify', 'verify')->name('verify');
        Route::post('/reset', 'reset')->name('reset');
    });
});

Route::middleware(['auth:sanctum', 'throttle:api'])->as('api.v1.')->group(function (): void {
    Route::get('/me', [MeController::class, 'show'])->name('me');
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // --- The customer's account application (docs/api/applications.md) ---
    Route::controller(ApplicationController::class)->prefix('applications')->as('applications.')->group(function (): void {
        Route::get('/current', 'current')->name('current');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}/steps/{step}', 'saveStep')->whereNumber('id')->whereAlpha('step')->name('steps.update');
        Route::post('/{id}/documents', 'uploadDocument')->whereNumber('id')->middleware('throttle:uploads')->name('documents.store');
        Route::get('/{id}/documents/{documentId}', 'documentFile')->whereNumber(['id', 'documentId'])->name('documents.show');
        Route::delete('/{id}/documents/{documentId}', 'deleteDocument')->whereNumber(['id', 'documentId'])->name('documents.destroy');
        Route::get('/{id}/agreement', 'agreement')->whereNumber('id')->name('agreement');
        Route::post('/{id}/submit', 'submit')->whereNumber('id')->name('submit');
        Route::get('/{id}/signed-copy', 'signedCopy')->whereNumber('id')->name('signed-copy');
    });
});
