<?php

namespace App\Services\Admin;

use App\Enums\StatusEnum;
use App\Models\LoginAttempt;
use App\Repositories\AdminRepository;
use App\Repositories\LoginAttemptRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Wrong passwords allowed for one email from one IP before it is locked.
     */
    public const MAX_FAILED_ATTEMPTS = 5;

    /**
     * How long the lock lasts, and the window the failed tries are counted in.
     */
    public const LOCK_SECONDS = 15 * 60;

    /**
     * @param  array{email: string, password: string}  $credentials
     * @return array{type: string, message: string, route: string, data: mixed, locked?: bool, retry_after?: int}
     */
    public function login(array $credentials, string $ip, ?string $userAgent = null): array
    {
        $email = Str::lower(trim($credentials['email']));
        $admin = AdminRepository::findByEmail($email);
        // Keyed by the account when it exists: MySQL matches "stäff@" to "staff@", so the email text alone could be varied to dodge the lock.
        $key = $this->throttleKey($admin ? 'admin:'.$admin->id : $email, $ip);
        $context = ['email' => $email, 'ip' => $ip, 'user_agent' => Str::limit((string) $userAgent, 255)];

        if (RateLimiter::tooManyAttempts($key.':lock', 1)) {
            Log::warning('Admin login refused: locked', $context);
            $this->record($context, LoginAttempt::LOCKED, $admin?->id);

            return $this->lockedResult(RateLimiter::availableIn($key.':lock'));
        }

        // Check a password even for an unknown email, so the answer takes the same time.
        $passwordMatches = Hash::check($credentials['password'], $admin?->password ?? self::dummyHash());
        if (! $admin || ! $passwordMatches) {
            return $this->failedAttempt($key, $context, adminId: $admin?->id);
        }

        if ($admin->status === StatusEnum::Inactive) {
            $this->record($context, LoginAttempt::INACTIVE, $admin->id);
            Auth::guard('admin')->logout();

            return [
                'type' => 'error',
                'message' => 'Your account is not activated. Please check your email or contact with administrator.',
                'route' => route('admin.login'),
                'data' => null,
            ];
        }

        RateLimiter::clear($key);
        session()->put('admin_login_at', now()->timestamp);
        Auth::guard('admin')->login($admin);
        AdminRepository::updateLogin($admin);
        Log::info('Admin login', $context + ['admin_id' => $admin->id]);
        $this->record($context, LoginAttempt::SUCCESS, $admin->id);

        return [
            'type' => 'success',
            'message' => 'Login successfully.',
            'route' => route('admin.dashboard'),
            'data' => null,
        ];
    }

    /**
     * @return array{type: string, message: string, route: string, data: null}
     */
    public function logout(): array
    {
        Auth::guard('admin')->logout();

        return [
            'type' => 'success',
            'message' => 'Logout successfully.',
            'route' => route('admin.login'),
            'data' => null,
        ];
    }

    /**
     * Count a wrong password; the last allowed one locks the email + IP pair.
     *
     * @param  array{email: string, ip: string, user_agent: string}  $context
     * @return array{type: string, message: string, route: string, data: mixed, locked?: bool, retry_after?: int}
     */
    private function failedAttempt(string $key, array $context, string $message = 'Invalid credentials', mixed $data = null, string $outcome = LoginAttempt::WRONG_PASSWORD, ?int $adminId = null): array
    {
        $this->record($context, $outcome, $adminId);
        RateLimiter::hit($key, self::LOCK_SECONDS);
        $attempts = RateLimiter::attempts($key);

        Log::warning('Admin login failed', $context + ['attempt' => $attempts]);

        if ($attempts >= self::MAX_FAILED_ATTEMPTS) {
            RateLimiter::clear($key);
            RateLimiter::hit($key.':lock', self::LOCK_SECONDS);
            Log::warning('Admin login locked', $context + ['minutes' => self::LOCK_SECONDS / 60]);

            return $this->lockedResult(self::LOCK_SECONDS);
        }

        return [
            'type' => 'error',
            'message' => $message,
            'route' => route('admin.login'),
            'data' => $data,
        ];
    }

    /**
     * @param  array{email: string, ip: string, user_agent: string}  $context
     */
    private function record(array $context, string $outcome, ?int $adminId = null): void
    {
        LoginAttemptRepository::record(LoginAttempt::GUARD_ADMIN, $context['email'], $outcome, $context['ip'], $context['user_agent'], adminId: $adminId);
    }

    /**
     * @return array{type: string, message: string, route: string, data: null, locked: bool, retry_after: int}
     */
    private function lockedResult(int $seconds): array
    {
        $minutes = max(1, (int) ceil($seconds / 60));

        return [
            'type' => 'error',
            'message' => "Too many failed login attempts. Try again in {$minutes} ".Str::plural('minute', $minutes).'.',
            'route' => route('admin.login'),
            'data' => null,
            'locked' => true,
            'retry_after' => $seconds,
        ];
    }

    /**
     * A fixed bcrypt hash (cost 12, same as real passwords) of a random value. Making one per
     * request would make unknown emails slower than real ones and give them away.
     */
    private static function dummyHash(): string
    {
        return '$2y$12$HxQiEbAysLWrV9WUly8BVugDsdUEUs43qm3ci4i8W9nKW3e7I6N4e';
    }

    private function throttleKey(string $account, string $ip): string
    {
        return 'admin-login:'.sha1($account.'|'.$ip);
    }
}
