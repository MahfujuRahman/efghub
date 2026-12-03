<?php

namespace App\Repositories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Model;

class AdminRepository extends Repository
{
    public static function model(): string
    {
        return Admin::class;
    }

    public static function findByEmail(string $email): ?Model
    {
        return self::query()->where('email', $email)->first();
    }

    public static function updateLogin(Model $admin): void
    {
        $admin->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->getClientIp(),
        ]);
    }

    public static function superAdminExists(): bool
    {
        return self::query()->role(Admin::SUPER_ADMIN_ROLE)->exists();
    }
}
