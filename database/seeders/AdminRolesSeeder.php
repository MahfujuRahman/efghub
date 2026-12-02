<?php

namespace Database\Seeders;

use App\Services\Admin\RolePermissionSyncService;
use Illuminate\Database\Seeder;

/**
 * Admin permissions and built-in roles. Safe to run on every deploy
 * (`php artisan db:seed --class=AdminRolesSeeder --force`). Creates no accounts:
 * the first Super Administrator comes from `php artisan admin:create-super-admin`.
 */
class AdminRolesSeeder extends Seeder
{
    public function run(RolePermissionSyncService $sync): void
    {
        $sync->sync();
    }
}
