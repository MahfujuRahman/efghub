<?php

namespace App\Services\Api\V1\Auth;

use App\Mail\PasswordResetCodeMail;
use App\Repositories\AuditLogRepository;
use App\Repositories\PasswordResetOtpRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Forgot password (social-cart-app pattern): code by email → reset token → new password.
 * The code is single use, expires, and allows 5 tries.
 */
class PasswordResetService
{
    private const CODE_TTL_MINUTES = 10;

    private const RESEND_COOLDOWN_SECONDS = 60;

    private const RESET_TOKEN_TTL_MINUTES = 15;

    private const MAX_ATTEMPTS = 5;

    /**
     * Step 1 — always answers the same, so it does not tell whether an email has an
     * account. Returns the plain code (null when nothing was sent) for local dev only.
     */
    public function forgot(string $email): ?string
    {
        $email = Str::lower($email);

        if (! UserRepository::emailExists($email)) {
            return null;
        }

        $existing = PasswordResetOtpRepository::findByEmail($email);

        if ($existing && ! $existing->canResend()) {
            return null;
        }

        $code = (string) random_int(100000, 999999);

        PasswordResetOtpRepository::upsertForEmail($email, [
            'otp' => Hash::make($code),
            'reset_token' => null,
            'reset_token_expires_at' => null,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            'resend_available_at' => now()->addSeconds(self::RESEND_COOLDOWN_SECONDS),
        ]);

        Mail::to($email)->queue(new PasswordResetCodeMail($code, self::CODE_TTL_MINUTES));

        return $code;
    }

    /**
     * Step 2 — check the code and give a short-lived reset token.
     *
     * @return array{reset_token: string}
     */
    public function verify(string $email, string $code): array
    {
        $record = PasswordResetOtpRepository::findByEmail(Str::lower($email));

        if (! $record || $record->isExpired()) {
            throw ValidationException::withMessages(['code' => [__('That code did not work. Check the code in the email, or send a new one.')]]);
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            throw ValidationException::withMessages(['code' => [__('Too many wrong codes. Please ask for a new code.')]]);
        }

        if (! Hash::check($code, $record->otp)) {
            $record->increment('attempts');

            throw ValidationException::withMessages(['code' => [__('That code did not work. Check the code in the email, or send a new one.')]]);
        }

        $token = Str::random(64);
        $record->update([
            'reset_token' => Hash::make($token),
            'reset_token_expires_at' => now()->addMinutes(self::RESET_TOKEN_TTL_MINUTES),
        ]);

        return ['reset_token' => $token];
    }

    /**
     * Step 3 — set the new password and sign the customer out everywhere else.
     */
    public function reset(Request $request): void
    {
        $email = $request->string('email')->lower()->toString();
        $record = PasswordResetOtpRepository::findByEmail($email);

        if (! $record || ! $record->reset_token || $record->reset_token_expires_at?->isPast()
            || ! Hash::check($request->string('reset_token')->toString(), $record->reset_token)) {
            throw ValidationException::withMessages(['reset_token' => [__('This reset has expired. Please start again.')]]);
        }

        $user = UserRepository::findByEmail($email);
        $user->forceFill([
            'password' => $request->string('password')->toString(),
            'remember_token' => Str::random(60),
        ])->save();

        $record->delete();
        UserRepository::endSessions($user->id);

        AuditLogRepository::recordUser('user.password_reset', $user);
    }
}
