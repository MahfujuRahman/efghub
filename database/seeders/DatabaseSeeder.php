<?php

namespace Database\Seeders;

use App\Repositories\PageRepository;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * AdminSeeder adds the demo Super Administrator on APP_ENV=local only. On any
     * other environment no account is seeded: create the first Super Administrator
     * with `php artisan admin:create-super-admin`.
     *
     * CmsSeeder adds placeholder website content only while the site has no pages,
     * so running `db:seed` on a live site never overwrites real content.
     */
    public function run(): void
    {
        $this->call([
            AdminRolesSeeder::class,
            AdminSeeder::class,
        ]);

        if (PageRepository::countAll() === 0) {
            $this->call(CmsSeeder::class);
        }
    }
}
