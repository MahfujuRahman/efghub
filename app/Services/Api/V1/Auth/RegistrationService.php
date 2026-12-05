<?php

namespace App\Services\Api\V1\Auth;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationStatusEnum;
use App\Http\Resources\UserResource;
use App\Mail\RegistrationCodeMail;
use App\Models\User;
use App\Repositories\AccountApplicationRepository;
use App\Repositories\AuditLogRepository;
use App\Repositories\EmailVerificationOtpRepository;
use App\Repositories\PageRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Account opening starts with the email (Phase 04): email → code → name and password.
 * The last step creates the customer, signs them in and opens their draft application
 * with the pre-check answers. Same code shape as social-cart-app's email verification.
 */
class RegistrationService
{
    private const CODE_TTL_MINUTES = 10;

    private const RESEND_COOLDOWN_SECONDS = 60;

    private const VERIFY_TOKEN_TTL_MINUTES = 30;

    private const MAX_ATTEMPTS = 5;

    /**
     * Step 1 — send (or resend) a code. Returns the plain code only so the controller can
     * show it on a local dev machine.
     */
    public function sendCode(string $email): string
    {
        $email = Str::lower($email);
        $existing = EmailVerificationOtpRepository::findByEmail($email);

        if ($existing && ! $existing->canResend()) {
            throw ValidationException::withMessages(['email' => [__('Please wait a minute before asking for another code.')]]);
        }

        $code = (string) random_int(100000, 999999);

        EmailVerificationOtpRepository::upsertForEmail($email, [
            'otp' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            'resend_available_at' => now()->addSeconds(self::RESEND_COOLDOWN_SECONDS),
            'verify_token' => null,
            'verify_token_expires_at' => null,
        ]);

        Mail::to($email)->queue(new RegistrationCodeMail($code, self::CODE_TTL_MINUTES));

        return $code;
    }

    /**
     * Step 2 — check the code and give a short-lived token for step 3.
     *
     * @return array{verify_token: string}
     */
    public function verifyCode(string $email, string $code): array
    {
        $record = EmailVerificationOtpRepository::findByEmail(Str::lower($email));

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
            'verify_token' => Hash::make($token),
            'verify_token_expires_at' => now()->addMinutes(self::VERIFY_TOKEN_TTL_MINUTES),
        ]);

        return ['verify_token' => $token];
    }

    /**
     * Step 3 — create the customer (email already proven), sign them in and open the draft
     * application with the pre-check answers.
     *
     * @return array{user: UserResource, application_id: int}
     */
    public function register(Request $request): array
    {
        $email = $request->string('email')->lower()->toString();
        $record = EmailVerificationOtpRepository::findByEmail($email);

        if (! $record || ! $record->verify_token || $record->verify_token_expires_at?->isPast()
            || ! Hash::check($request->string('verify_token')->toString(), $record->verify_token)) {
            throw ValidationException::withMessages(['email' => [__('Please confirm your email again.')]]);
        }

        $type = AccountTypeEnum::from($request->string('account_type')->toString());

        [$user, $application] = DB::transaction(function () use ($request, $email, $type): array {
            /** @var User $user */
            $user = UserRepository::create([
                'name' => $request->string('name')->squish()->toString(),
                'email' => $email,
                'password' => $request->string('password')->toString(),
                'terms_version' => $this->termsVersion(),
                'terms_accepted_at' => now(),
            ]);
            $user->forceFill([
                'email_verified_at' => now(),
                'customer_number' => 'C'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT),
            ])->save();

            $application = AccountApplicationRepository::create([
                'user_id' => $user->id,
                'type' => $type,
                'status' => ApplicationStatusEnum::Draft,
                'data' => ['precheck' => (array) $request->input('precheck', [])],
            ]);
            $application->statusHistories()->create([
                'from_status' => null,
                'to_status' => ApplicationStatusEnum::Draft,
                'actor_type' => 'user',
                'actor_id' => $user->id,
            ]);

            return [$user, $application];
        });

        $record->delete();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        AuditLogRepository::recordUser('user.register', $user, $application, ['account_type' => $type->value]);

        return ['user' => new UserResource($user), 'application_id' => $application->id];
    }

    /**
     * The terms page's last change, as the version the customer accepted.
     */
    private function termsVersion(): string
    {
        $page = PageRepository::findPublishedBySlug('terms');

        return $page ? $page->updated_at->format('Y-m-d H:i:s') : 'unpublished';
    }
}
