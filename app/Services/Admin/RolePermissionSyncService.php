<?php

namespace App\Services\Admin;

use App\Models\Admin;
use App\Support\AdminPermissions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Keeps the admin permissions and built-in roles in line with the routes. Safe to run
 * on every deploy, and it never takes away what a Super Administrator granted by hand:
 *  - every permission the admin routes ask for exists;
 *  - a permission no route asks for any more is removed;
 *  - the Super Administrator role exists (it passes every check through Gate::before);
 *  - each other built-in role gets its default resources when first created, and later
 *    only the permissions that are new in this run.
 */
class RolePermissionSyncService
{
    public function __construct(private readonly PermissionRegistrar $registrar) {}

    public function sync(): void
    {
        $this->registrar->forgetCachedPermissions();

        $names = array_keys(AdminPermissions::all());

        if ($names === []) {
            return;
        }

        $added = [];

        foreach ($names as $name) {
            if (Permission::findOrCreate($name, AdminPermissions::GUARD)->wasRecentlyCreated) {
                $added[] = $name;
            }
        }

        Permission::query()
            ->where('guard_name', AdminPermissions::GUARD)
            ->whereNotIn('name', $names)
            ->get()
            ->each(fn (Permission $permission): ?bool => $permission->delete());

        Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, AdminPermissions::GUARD);

        foreach (AdminPermissions::ROLE_DEFAULT_RESOURCES as $roleName => $resources) {
            $role = Role::findOrCreate($roleName, AdminPermissions::GUARD);
            $candidates = $role->wasRecentlyCreated ? $names : $added;

            $role->givePermissionTo(array_values(array_filter(
                $candidates,
                fn (string $name): bool => in_array(explode('.', $name, 2)[0], $resources, true),
            )));
        }

        $this->registrar->forgetCachedPermissions();
    }
}
