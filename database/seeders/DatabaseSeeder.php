<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * AdminSeeder adds the demo Super Administrator on APP_ENV=local only. On any
     * other environment no account is seeded: create the first Super Administrator
     * with `php artisan admin:create-super-admin`.
     */
    public function run(): void
    {
        $this->call([
            AdminRolesSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
