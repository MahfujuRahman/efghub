<?php

use App\Models\LoginAttempt;
use App\Models\User;

/**
 * Customer login, logout and the lock after five wrong passwords.
 */
it('logs the customer in, records it, and logs them out', function (): void {
    $user = User::factory()->create(['email' => 'alex@example.com', 'password' => 'Str0ng!Passw0rd']);

    fromSpa()->postJson('/api/v1/auth/login', ['email' => 'Alex@Example.com', 'password' => 'Str0ng!Passw0rd'])
        ->assertOk()->assertJsonPath('data.user.id', $user->id);
    $this->assertAuthenticatedAs($user, 'web');
    expect(LoginAttempt::query()->where('guard', 'web')->where('outcome', LoginAttempt::SUCCESS)->where('user_id', $user->id)->exists())->toBeTrue()
        ->and($user->refresh()->last_login_at)->not->toBeNull();

    fromSpa()->postJson('/api/v1/auth/logout')->assertOk();
    $this->assertGuest('web');
});

it('gives the same answer for a wrong password and an unknown email', function (): void {
    User::factory()->create(['email' => 'alex@example.com']);

    $wrongPassword = fromSpa()->postJson('/api/v1/auth/login', ['email' => 'alex@example.com', 'password' => 'nope'])->assertUnprocessable()->json('errors.email.0');
    $unknown = fromSpa()->postJson('/api/v1/auth/login', ['email' => 'nobody@example.com', 'password' => 'nope'])->assertUnprocessable()->json('errors.email.0');

    expect($wrongPassword)->toBe($unknown);
    $this->assertGuest('web');
});

it('locks the account for this IP after five wrong passwords, even with the right one', function (): void {
    User::factory()->create(['email' => 'alex@example.com', 'password' => 'Str0ng!Passw0rd']);

    foreach (range(1, 5) as $try) {
        fromSpa()->postJson('/api/v1/auth/login', ['email' => 'alex@example.com', 'password' => 'wrong'])->assertUnprocessable();
    }

    fromSpa()->postJson('/api/v1/auth/login', ['email' => 'alex@example.com', 'password' => 'Str0ng!Passw0rd'])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', fn (string $message): bool => str_contains($message, 'Too many failed attempts'));
    $this->assertGuest('web');
    expect(LoginAttempt::query()->where('outcome', LoginAttempt::LOCKED)->exists())->toBeTrue();
});

it('throttles the sign-in endpoints per IP', function (): void {
    foreach (range(1, 10) as $try) {
        fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => "x{$try}@example.com"])->assertOk();
    }

    fromSpa()->postJson('/api/v1/auth/password/forgot', ['email' => 'x@example.com'])->assertTooManyRequests();
});
