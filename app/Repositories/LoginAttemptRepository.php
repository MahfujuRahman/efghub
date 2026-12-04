<?php

namespace App\Repositories;

use App\Models\LoginAttempt;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LoginAttemptRepository extends Repository
{
    public static function model(): string
    {
        return LoginAttempt::class;
    }

    public static function record(
        string $guard,
        string $email,
        string $outcome,
        ?string $ip,
        ?string $userAgent,
        ?int $adminId = null,
        ?int $userId = null,
    ): Model {
        return self::create([
            'guard' => $guard,
            'email' => Str::limit(Str::lower(trim($email)), 191, ''),
            'admin_id' => $adminId,
            'user_id' => $userId,
            'outcome' => $outcome,
            'ip_address' => $ip,
            'user_agent' => Str::limit((string) $userAgent, 255, ''),
        ]);
    }

    /**
     * The latest admin-panel sign-in tries, newest first.
     *
     * @return Collection<int, Model>
     */
    public static function recentAdminAttempts(int $limit): Collection
    {
        return self::query()->where('guard', LoginAttempt::GUARD_ADMIN)->latest('id')->limit($limit)->get();
    }
}
