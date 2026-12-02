<?php

namespace App\Repositories;

use App\Models\Admin;

class AdminRepository extends Repository
{
    public static function model(): string
    {
        return Admin::class;
    }

    public static function findByEmail(string $email): ?Admin
    {
        return Admin::query()->where('email', $email)->first();
    }

    public static function updateLogin(Admin $admin): void
    {
        $admin->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->getClientIp(),
        ]);
    }

    public static function superAdminExists(): bool
    {
        return Admin::query()->role(Admin::SUPER_ADMIN_ROLE)->exists();
    }
}
