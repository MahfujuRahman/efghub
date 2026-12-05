<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserRepository extends Repository
{
    public static function model(): string
    {
        return User::class;
    }

    public static function findByEmail(string $email): ?Model
    {
        return self::query()->where('email', $email)->first();
    }

    public static function emailExists(string $email): bool
    {
        return self::query()->where('email', $email)->exists();
    }

    /**
     * Signs the customer out on every device (database session driver).
     */
    public static function endSessions(int $userId): void
    {
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table', 'sessions'))->where('user_id', $userId)->delete();
        }
    }
}
