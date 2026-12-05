<?php

use App\Models\Admin;
use App\Services\Admin\RolePermissionSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
*/

/**
 * An active admin holding exactly the given permissions (through a one-off role).
 *
 * @param  array<int, string>  $permissions
 */
function adminWithPermissions(array $permissions = []): Admin
{
    app(RolePermissionSyncService::class)->sync();

    $admin = Admin::factory()->create();

    if ($permissions !== []) {
        $role = Role::create(['name' => 'Test role '.uniqid(), 'guard_name' => 'admin']);
        $role->givePermissionTo($permissions);
        $admin->assignRole($role);
    }

    return $admin;
}

function superAdmin(): Admin
{
    app(RolePermissionSyncService::class)->sync();

    $admin = Admin::factory()->create();
    $admin->assignRole(Admin::SUPER_ADMIN_ROLE);

    return $admin;
}

function adminPath(string $path = ''): string
{
    return '/admin'.($path === '' ? '' : '/'.ltrim($path, '/'));
}

/**
 * Requests as the Vue SPA sends them: from the site's own origin, so Sanctum starts a
 * session (login and sign-up need one).
 */
function fromSpa(): TestCase
{
    return test()->withHeader('Referer', config('app.url').'/');
}
