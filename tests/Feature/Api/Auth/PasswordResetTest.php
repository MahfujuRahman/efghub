<?php

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Forgot password: code by email → reset token → new password.
 */
beforeEach(fn () => Mail::fake());

it('resets the password end to end with a single-use code', function (): void {
    $user = User::factory()->create(['email' => 'alex@example.com']);

    fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => 'alex@example.com'])->assertOk();

    $code = null;
    Mail::assertQueued(PasswordResetCodeMail::class, function (PasswordResetCodeMail $mail) use (&$code): bool {
        $code = $mail->code;

        return $mail->hasTo('alex@example.com');
    });

    $token = fromSpa()->postJson('/api/v1/auth/password/verify', ['email' => 'alex@example.com', 'code' => $code])->assertOk()->json('data.reset_token');

    fromSpa()->postJson('/api/v1/auth/password/reset', [
        'email' => 'alex@example.com', 'reset_token' => $token, 'password' => 'N3w!Password99', 'password_confirmation' => 'N3w!Password99',
    ])->assertOk();

    expect(Hash::check('N3w!Password99', $user->refresh()->password))->toBeTrue();

    fromSpa()->postJson('/api/v1/auth/password/reset', [
        'email' => 'alex@example.com', 'reset_token' => $token, 'password' => 'An0ther!Pass99', 'password_confirmation' => 'An0ther!Pass99',
    ])->assertUnprocessable()->assertJsonValidationErrors(['reset_token']);
});

it('answers the same for an unknown email and sends nothing', function (): void {
    $known = User::factory()->create(['email' => 'alex@example.com']);

    $forKnown = fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => $known->email])->assertOk()->json('message');
    $forUnknown = fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => 'nobody@example.com'])->assertOk()->json('message');

    expect($forKnown)->toBe($forUnknown);
    Mail::assertQueuedCount(1);
});

it('refuses an expired reset code', function (): void {
    User::factory()->create(['email' => 'alex@example.com']);
    fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => 'alex@example.com']);

    $code = null;
    Mail::assertQueued(PasswordResetCodeMail::class, function (PasswordResetCodeMail $mail) use (&$code): bool {
        $code = $mail->code;

        return true;
    });

    $this->travel(11)->minutes();

    fromSpa()->postJson('/api/v1/auth/password/verify', ['email' => 'alex@example.com', 'code' => $code])->assertUnprocessable();
});
