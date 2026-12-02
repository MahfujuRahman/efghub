<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\RecordAdminAudit;
use Illuminate\Support\Facades\Route;

Route::get('{segment}', static function () {
    return redirect()->route('admin.login');
})->where('segment', 'ad(min)?|adm(in)?|admi(n)?|admin?')->name('admin.partial');

Route::controller(AuthController::class)->as('admin.')->group(function () {
    Route::get('/admin-login', 'index')->name('login')->middleware('admin.guest');
    Route::post('admin-authenticate', 'authenticate')->name('authenticate');
    Route::get('admin-logout', 'logout')->name('logout');
});

Route::middleware(['auth:admin', 'admin', RecordAdminAudit::class])->group(function () {
    Route::prefix('admin')->as('admin.')->group(function () {
        Route::controller(DashboardController::class)->prefix('dashboard')->group(function () {
            Route::get('/', 'index')->name('dashboard')->middleware('permission:dashboard.view');
        });
    });
});
