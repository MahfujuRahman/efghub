<?php

use App\Enums\ApplicationStatusEnum;
use App\Mail\RegistrationCodeMail;
use App\Models\AccountApplication;
use App\Models\AuditLog;
use App\Models\EmailVerificationOtp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/**
 * Account opening, email first: code → check → name, password, terms → signed in with a draft.
 */
function registrationCode(string $email): string
{
    $code = null;
    Mail::assertQueued(RegistrationCodeMail::class, function (RegistrationCodeMail $mail) use ($email, &$code): bool {
        $code = $mail->code;

        return $mail->hasTo($email);
    });

    return $code;
}

function verifiedToken(string $email): string
{
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => $email])->assertOk();

    return fromSpa()->postJson('/api/v1/auth/register/verify-code', ['email' => $email, 'code' => registrationCode($email)])
        ->assertOk()->json('data.verify_token');
}

function registrationPayload(string $email, string $token, array $overrides = []): array
{
    return [
        'email' => $email,
        'verify_token' => $token,
        'name' => 'Alex Example',
        'password' => 'Str0ng!Passw0rd',
        'password_confirmation' => 'Str0ng!Passw0rd',
        'accept_terms' => true,
        'account_type' => 'individual',
        'precheck' => ['country_of_residence' => 'GB', 'nationality' => 'FR', 'is_adult' => true],
        ...$overrides,
    ];
}

beforeEach(fn () => Mail::fake());

it('emails a code, accepts it and creates the signed-in customer with a draft application', function (): void {
    $token = verifiedToken('alex@example.com');

    fromSpa()->postJson('/api/v1/auth/register', registrationPayload('alex@example.com', $token))
        ->assertCreated()
        ->assertJsonPath('data.user.email', 'alex@example.com');

    $user = User::query()->where('email', 'alex@example.com')->sole();
    expect($user->email_verified_at)->not->toBeNull()
        ->and($user->customer_number)->toBe('C'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT))
        ->and($user->terms_accepted_at)->not->toBeNull()
        ->and($user->terms_version)->not->toBeEmpty();
    $this->assertAuthenticatedAs($user, 'web');

    $application = AccountApplication::query()->sole();
    expect($application->status)->toBe(ApplicationStatusEnum::Draft)
        ->and($application->section('precheck')['nationality'])->toBe('FR')
        ->and($application->statusHistories()->count())->toBe(1);
    expect(EmailVerificationOtp::query()->count())->toBe(0);
    expect(AuditLog::query()->where('action', 'user.register')->exists())->toBeTrue();
});

it('stores the code hashed, never in plain text', function (): void {
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertOk();

    expect(EmailVerificationOtp::query()->sole()->otp)->not->toBe(registrationCode('alex@example.com'));
});

it('tells an email that already has an account to log in instead', function (): void {
    User::factory()->create(['email' => 'taken@example.com']);

    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'taken@example.com'])
        ->assertUnprocessable()->assertJsonValidationErrors(['email' => 'This email already has a login. Please log in instead.']);
});

it('makes the customer wait a minute before a new code', function (): void {
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertOk();
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertUnprocessable();

    $this->travel(61)->seconds();
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertOk();
});

it('refuses a wrong code and blocks the code after five wrong tries', function (): void {
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertOk();
    $code = registrationCode('alex@example.com');
    $wrong = $code === '111111' ? '222222' : '111111';

    foreach (range(1, 5) as $try) {
        fromSpa()->postJson('/api/v1/auth/register/verify-code', ['email' => 'alex@example.com', 'code' => $wrong])->assertUnprocessable();
    }

    fromSpa()->postJson('/api/v1/auth/register/verify-code', ['email' => 'alex@example.com', 'code' => $code])
        ->assertUnprocessable()->assertJsonValidationErrors(['code']);
});

it('refuses an expired code', function (): void {
    fromSpa()->postJson('/api/v1/auth/register/send-code', ['email' => 'alex@example.com'])->assertOk();
    $code = registrationCode('alex@example.com');

    $this->travel(11)->minutes();

    fromSpa()->postJson('/api/v1/auth/register/verify-code', ['email' => 'alex@example.com', 'code' => $code])->assertUnprocessable();
});

it('refuses to create the customer without a confirmed email', function (): void {
    fromSpa()->postJson('/api/v1/auth/register', registrationPayload('alex@example.com', str_repeat('a', 64)))
        ->assertUnprocessable()->assertJsonValidationErrors(['email']);

    expect(User::query()->count())->toBe(0);
});

it('needs a strong password, the terms and valid pre-check answers', function (array $overrides, string $field): void {
    $token = verifiedToken('alex@example.com');

    fromSpa()->postJson('/api/v1/auth/register', registrationPayload('alex@example.com', $token, $overrides))
        ->assertUnprocessable()->assertJsonValidationErrors([$field]);
})->with([
    'weak password' => [['password' => 'password', 'password_confirmation' => 'password'], 'password'],
    'terms not accepted' => [['accept_terms' => false], 'accept_terms'],
    'unknown account type' => [['account_type' => 'wealth'], 'account_type'],
    'not an adult' => [['precheck' => ['country_of_residence' => 'GB', 'nationality' => 'GB', 'is_adult' => false]], 'precheck.is_adult'],
    'corporate not in the register' => [['account_type' => 'corporate', 'precheck' => ['country_of_incorporation' => 'GB', 'legal_form' => 'limited_company', 'held_by_company' => 'no', 'is_registered' => false]], 'precheck.is_registered'],
]);
