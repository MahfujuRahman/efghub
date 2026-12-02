<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use Illuminate\Database\Seeder;

/**
 * Demo Super Administrator for local development (social-cart-app AdminSeeder).
 * Only runs when APP_ENV=local; the sign-in page shows these details, with an
 * Autofill button, in the same environment only.
 */
class AdminSeeder extends Seeder
{
    public const DEMO_EMAIL = 'admin@example.com';

    public const DEMO_PASSWORD = '12345678';

    public function run(): void
    {
        if (! app()->isLocal() || AdminRepository::findByEmail(self::DEMO_EMAIL)) {
            return;
        }

        /** @var Admin $admin */
        $admin = AdminRepository::create([
            'name' => 'Administrator',
            'phone' => '01000000000',
            'email' => self::DEMO_EMAIL,
            'password' => self::DEMO_PASSWORD,
            'password_changed_at' => now(),
            'status' => StatusEnum::Active,
        ]);

        $admin->assignRole(Admin::SUPER_ADMIN_ROLE);
    }
}
