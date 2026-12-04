<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\RedirectIfAdminLoggedIn;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api/v1',
        then: function (): void {
            // Admin portal (Blade). Registered before web.php because web.php ends
            // with the Vue SPA catch-all, which must be the very last route.
            Route::middleware('web')->group(base_path('routes/admin.php'));

            Route::middleware('web')->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The Vue SPA signs in with Laravel's session cookie through Sanctum.
        $middleware->statefulApi();

        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'admin.guest' => RedirectIfAdminLoggedIn::class,
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        // Signed-out admins go to the admin sign-in page; everyone else to the SPA login.
        $middleware->redirectGuestsTo(
            fn (Request $request): string => $request->is('admin*')
                ? route('admin.login')
                : '/login',
        );

        $middleware->redirectUsersTo(
            fn (Request $request): string => $request->is('admin*')
                ? route('admin.dashboard')
                : '/',
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
