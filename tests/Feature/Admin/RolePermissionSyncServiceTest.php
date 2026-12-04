<?php

use App\Models\Admin;
use App\Services\Admin\RolePermissionSyncService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

it('creates every permission the admin routes ask for and the built-in roles', function (): void {
    app(RolePermissionSyncService::class)->sync();

    expect(Permission::query()->where('guard_name', 'admin')->pluck('name')->all())->toContain('dashboard.view');

    foreach ([Admin::SUPER_ADMIN_ROLE, 'KYC Administrator', 'Account Administrator', 'Finance Administrator'] as $role) {
        expect(Role::query()->where(['name' => $role, 'guard_name' => 'admin'])->exists())->toBeTrue();
    }

    expect(Role::findByName('KYC Administrator', 'admin')->hasPermissionTo('dashboard.view'))->toBeTrue();
});

it('removes a permission that no admin route asks for any more', function (): void {
    Permission::create(['name' => 'retired-page.view', 'guard_name' => 'admin']);

    app(RolePermissionSyncService::class)->sync();

    expect(Permission::query()->where('name', 'retired-page.view')->exists())->toBeFalse();
});

it('does not give back a permission a Super Administrator removed from a built-in role', function (): void {
    $sync = app(RolePermissionSyncService::class);
    $sync->sync();

    Role::findByName('Finance Administrator', 'admin')->revokePermissionTo('dashboard.view');

    $sync->sync();

    expect(Role::findByName('Finance Administrator', 'admin')->fresh()->hasPermissionTo('dashboard.view'))->toBeFalse();
});

it('can run repeatedly without creating duplicates', function (): void {
    $sync = app(RolePermissionSyncService::class);
    $sync->sync();
    $permissions = Permission::query()->count();
    $roles = Role::query()->count();

    $sync->sync();

    expect(Permission::query()->count())->toBe($permissions)
        ->and(Role::query()->count())->toBe($roles);
});
