<?php

namespace App\Repositories;

use App\Models\EmailVerificationOtp;
use Illuminate\Database\Eloquent\Model;

class EmailVerificationOtpRepository extends Repository
{
    public static function model(): string
    {
        return EmailVerificationOtp::class;
    }

    public static function findByEmail(string $email): ?Model
    {
        return self::query()->where('email', $email)->first();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function upsertForEmail(string $email, array $attributes): Model
    {
        return self::query()->updateOrCreate(['email' => $email], $attributes);
    }
}
