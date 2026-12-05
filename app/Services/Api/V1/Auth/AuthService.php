<?php

namespace App\Services\Api\V1\Auth;

use App\Http\Resources\UserResource;
use App\Models\LoginAttempt;
use App\Repositories\AuditLogRepository;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Customer sign-in, with the same lock as the admin sign-in (Admin\AuthService):
 * 5 wrong passwords for one account from one IP lock it for 15 minutes.
 */
class AuthService
{
    public const MAX_FAILED_ATTEMPTS = 5;

    public const LOCK_SECONDS = 15 * 60;

    /**
     * @return array{user: UserResource}
     */
    public function login(Request $request): array
    {
        $email = $request->string('email')->lower()->trim()->toString();
        $user = UserRepository::findByEmail($email);
        $key = 'customer-login:'.sha1(($user ? 'user:'.$user->id : $email).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key.':lock', 1)) {
            $this->record($request, $email, LoginAttempt::LOCKED, $user?->id);

            throw $this->lockedException(RateLimiter::availableIn($key.':lock'));
        }

        // Check a password even for an unknown email, so the answer takes the same time.
        $passwordMatches = Hash::check($request->string('password')->toString(), $user?->password ?? self::dummyHash());

        if (! $user || ! $passwordMatches) {
            $this->record($request, $email, LoginAttempt::WRONG_PASSWORD, $user?->id);
            RateLimiter::hit($key, self::LOCK_SECONDS);

            if (RateLimiter::attempts($key) >= self::MAX_FAILED_ATTEMPTS) {
                RateLimiter::clear($key);
                RateLimiter::hit($key.':lock', self::LOCK_SECONDS);

                throw $this->lockedException(self::LOCK_SECONDS);
            }

            throw ValidationException::withMessages(['email' => [__('The email or password is wrong.')]]);
        }

        RateLimiter::clear($key);
        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $this->record($request, $email, LoginAttempt::SUCCESS, $user->id);
        AuditLogRepository::recordUser('user.login', $user);

        return ['user' => new UserResource($user)];
    }

    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    private function record(Request $request, string $email, string $outcome, ?int $userId): void
    {
        LoginAttemptRepository::record(LoginAttempt::GUARD_WEB, $email, $outcome, $request->ip(), $request->userAgent(), userId: $userId);
    }

    private function lockedException(int $seconds): ValidationException
    {
        $minutes = max(1, (int) ceil($seconds / 60));

        return ValidationException::withMessages([
            'email' => [__('Too many failed attempts. Try again in :minutes :unit.', ['minutes' => $minutes, 'unit' => Str::plural('minute', $minutes)])],
        ]);
    }

    /**
     * A fixed bcrypt hash of a random value (see Admin\AuthService::dummyHash()).
     */
    private static function dummyHash(): string
    {
        return '$2y$12$HxQiEbAysLWrV9WUly8BVugDsdUEUs43qm3ci4i8W9nKW3e7I6N4e';
    }
}
