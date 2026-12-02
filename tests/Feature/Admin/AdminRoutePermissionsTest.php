<?php

use App\Http\Middleware\RecordAdminAudit;
use App\Support\AdminPermissions;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;

/**
 * Every route of the admin portal: named admin.* or living under /admin.
 *
 * @return array<int, Route>
 */
function adminRoutes(): array
{
    return collect(RouteFacade::getRoutes()->getRoutes())
        ->filter(fn (Route $route): bool => str_starts_with((string) $route->getName(), 'admin.')
            || $route->uri() === 'admin'
            || str_starts_with($route->uri(), 'admin/'))
        ->values()
        ->all();
}

test('every admin route is named admin.*', function (): void {
    foreach (adminRoutes() as $route) {
        expect((string) $route->getName())->toStartWith('admin.', "/{$route->uri()} has no admin.* name");
    }
});

test('every admin route outside the open groups is signed-in, checked, audited and permission-guarded', function (): void {
    $guarded = 0;

    foreach (adminRoutes() as $route) {
        $permission = AdminPermissions::forRoute($route->getName());

        if ($permission === null) {
            continue;
        }

        $guarded++;

        expect($route->gatherMiddleware())->toContain(
            'auth:admin',
            'admin',
            RecordAdminAudit::class,
            'permission:'.$permission,
        );
    }

    expect($guarded)->toBeGreaterThan(0);
});

test('admin GET routes only read or show a form, so no state change is reachable through a link', function (): void {
    foreach (adminRoutes() as $route) {
        $permission = AdminPermissions::forRoute($route->getName());

        if ($permission === null || ! in_array('GET', $route->methods(), true)) {
            continue;
        }

        $last = (string) last(explode('.', (string) $route->getName()));
        $isFormPage = in_array($last, ['create', 'edit'], true);

        expect(str_ends_with($permission, '.view') || $isFormPage)
            ->toBeTrue("{$route->getName()} is a GET route but changes something ({$permission})");
    }
});

test('route names map to the expected permission actions', function (?string $routeName, ?string $permission): void {
    expect(AdminPermissions::forRoute($routeName))->toBe($permission);
})->with([
    ['admin.dashboard', 'dashboard.view'],
    ['admin.customer.index', 'customer.view'],
    ['admin.customer.show', 'customer.view'],
    ['admin.customer.create', 'customer.create'],
    ['admin.customer.store', 'customer.create'],
    ['admin.customer.edit', 'customer.update'],
    ['admin.customer.update', 'customer.update'],
    ['admin.customer.delete', 'customer.destroy'],
    ['admin.deposit.approve', 'deposit.approve'],
    ['admin.ledger.reverse', 'ledger.reverse'],
    ['admin.account.suspend', 'account.suspend'],
    ['admin.login', null],
    ['admin.authenticate', null],
    ['admin.logout', null],
    ['admin.partial', null],
    ['spa', null],
    [null, null],
]);
