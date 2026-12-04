<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Cms\BannerController;
use App\Http\Controllers\Admin\Cms\ContactMessageController;
use App\Http\Controllers\Admin\Cms\FaqController;
use App\Http\Controllers\Admin\Cms\HomePageController;
use App\Http\Controllers\Admin\Cms\MenuItemController;
use App\Http\Controllers\Admin\Cms\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\SeoMetaController;
use App\Http\Controllers\Admin\Settings\BrandingController;
use App\Http\Controllers\Admin\Settings\GeneralSettingController;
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

        Route::controller(HeaderController::class)->prefix('header')->group(function () {
            Route::get('/alerts', 'alerts')->name('header.alerts');
            Route::get('/search', 'search')->name('header.search');
        });

        // Website content (Phase 03) — home page, menus, pages, FAQs, banners, SEO meta and contact messages.
        Route::prefix('cms')->group(function () {
            Route::controller(HomePageController::class)->prefix('home-page')->group(function () {
                Route::get('/', 'index')->name('home-page.index')->middleware('permission:home-page.view');
                Route::post('/', 'update')->name('home-page.update')->middleware('permission:home-page.update');
            });

            Route::controller(MenuItemController::class)->prefix('menu')->group(function () {
                Route::get('/list', 'index')->name('menu-item.index')->middleware('permission:menu-item.view');
                Route::get('/create', 'create')->name('menu-item.create')->middleware('permission:menu-item.create');
                Route::post('/store', 'store')->name('menu-item.store')->middleware('permission:menu-item.create');
                Route::get('/edit/{id}', 'edit')->name('menu-item.edit')->middleware('permission:menu-item.update');
                Route::post('/update/{id}', 'update')->name('menu-item.update')->middleware('permission:menu-item.update');
                Route::post('/status/update/{id}', 'statusUpdate')->name('menu-item.status.update')->middleware('permission:menu-item.update');
                Route::delete('/delete/{id}', 'destroy')->name('menu-item.delete')->middleware('permission:menu-item.destroy');
            });

            Route::controller(PageController::class)->prefix('page')->group(function () {
                Route::get('/list', 'index')->name('page.index')->middleware('permission:page.view');
                Route::get('/create', 'create')->name('page.create')->middleware('permission:page.create');
                Route::post('/store', 'store')->name('page.store')->middleware('permission:page.create');
                Route::get('/edit/{id}', 'edit')->name('page.edit')->middleware('permission:page.update');
                Route::post('/update/{id}', 'update')->name('page.update')->middleware('permission:page.update');
                Route::post('/status/update/{id}', 'statusUpdate')->name('page.status.update')->middleware('permission:page.update');
                Route::delete('/delete/{id}', 'destroy')->name('page.delete')->middleware('permission:page.destroy');
            });

            Route::controller(FaqController::class)->prefix('faq')->group(function () {
                Route::get('/list', 'index')->name('faq.index')->middleware('permission:faq.view');
                Route::get('/create', 'create')->name('faq.create')->middleware('permission:faq.create');
                Route::post('/store', 'store')->name('faq.store')->middleware('permission:faq.create');
                Route::get('/edit/{id}', 'edit')->name('faq.edit')->middleware('permission:faq.update');
                Route::post('/update/{id}', 'update')->name('faq.update')->middleware('permission:faq.update');
                Route::post('/status/update/{id}', 'statusUpdate')->name('faq.status.update')->middleware('permission:faq.update');
                Route::delete('/delete/{id}', 'destroy')->name('faq.delete')->middleware('permission:faq.destroy');
            });

            Route::controller(BannerController::class)->prefix('banner')->group(function () {
                Route::get('/list', 'index')->name('banner.index')->middleware('permission:banner.view');
                Route::get('/create', 'create')->name('banner.create')->middleware('permission:banner.create');
                Route::post('/store', 'store')->name('banner.store')->middleware('permission:banner.create');
                Route::get('/edit/{id}', 'edit')->name('banner.edit')->middleware('permission:banner.update');
                Route::post('/update/{id}', 'update')->name('banner.update')->middleware('permission:banner.update');
                Route::post('/status/update/{id}', 'statusUpdate')->name('banner.status.update')->middleware('permission:banner.update');
                Route::delete('/delete/{id}', 'destroy')->name('banner.delete')->middleware('permission:banner.destroy');
            });

            Route::controller(SeoMetaController::class)->prefix('seo-meta')->group(function () {
                Route::get('/list', 'index')->name('seo-meta.index')->middleware('permission:seo-meta.view');
                Route::get('/create', 'create')->name('seo-meta.create')->middleware('permission:seo-meta.create');
                Route::post('/store', 'store')->name('seo-meta.store')->middleware('permission:seo-meta.create');
                Route::get('/edit/{id}', 'edit')->name('seo-meta.edit')->middleware('permission:seo-meta.update');
                Route::post('/update/{id}', 'update')->name('seo-meta.update')->middleware('permission:seo-meta.update');
                Route::delete('/delete/{id}', 'destroy')->name('seo-meta.delete')->middleware('permission:seo-meta.destroy');
            });

            Route::controller(ContactMessageController::class)->prefix('contact-message')->group(function () {
                Route::get('/list', 'index')->name('contact-message.index')->middleware('permission:contact-message.view');
                Route::get('/show/{id}', 'show')->name('contact-message.show')->middleware('permission:contact-message.view');
                Route::post('/mark-handled/{id}', 'markHandled')->name('contact-message.mark-handled')->middleware('permission:contact-message.update');
            });
        });

        // Settings — its own sidebar section.
        Route::prefix('settings')->group(function () {
            Route::controller(GeneralSettingController::class)->prefix('general')->group(function () {
                Route::get('/', 'index')->name('general-setting.index')->middleware('permission:general-setting.view');
                Route::post('/', 'update')->name('general-setting.update')->middleware('permission:general-setting.update');
            });

            Route::controller(BrandingController::class)->prefix('branding')->group(function () {
                Route::get('/', 'index')->name('branding.index')->middleware('permission:branding.view');
                Route::post('/', 'update')->name('branding.update')->middleware('permission:branding.update');
                Route::delete('/logo', 'removeLogo')->name('branding.remove-logo')->middleware('permission:branding.update');
                Route::delete('/favicon', 'removeFavicon')->name('branding.remove-favicon')->middleware('permission:branding.update');
            });
        });
    });
});
