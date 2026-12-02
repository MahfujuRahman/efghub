<?php

use App\Models\Admin;
use App\Models\LoginAttempt;
use App\Services\Admin\AuthService;
use Database\Seeders\AdminSeeder;

it('renders the admin sign-in page without any credentials on it', function (): void {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee(route('admin.authenticate'), false)
        ->assertDontSee('Autofill');
});

it('sends short admin paths to the sign-in page', function (string $path): void {
    $this->get($path)->assertRedirect(route('admin.login'));
})->with(['/ad', '/adm', '/admi', '/admin']);

it('sends a signed-in admin from the sign-in page to the dashboard', function (): void {
    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->get(route('admin.login'))
        ->assertRedirect(route('admin.dashboard'));
});

it('signs in with the correct credentials, starts a new session and records the attempt', function (): void {
    $admin = Admin::factory()->create(['email' => 'staff@example.com']);
    $this->get(route('admin.login'));
    $sessionBefore = session()->getId();

    $response = $this->postJson(route('admin.authenticate'), [
        'email' => 'STAFF@example.com',
        'password' => 'password',
    ]);

    $response->assertOk()->assertJson([
        'status' => true,
        'type' => 'success',
        'redirect_to' => route('admin.dashboard'),
        'data' => null,
    ]);
    $this->assertAuthenticatedAs($admin, 'admin');
    expect(session()->getId())->not->toBe($sessionBefore)
        ->and($admin->fresh()->last_login_at)->not->toBeNull();
    $this->assertDatabaseHas('login_attempts', [
        'guard' => 'admin',
        'email' => 'staff@example.com',
        'admin_id' => $admin->id,
        'outcome' => LoginAttempt::SUCCESS,
    ]);
});

it('does not set a remember-me cookie for admins', function (): void {
    Admin::factory()->create(['email' => 'staff@example.com']);

    $response = $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'password']);

    $rememberCookies = collect($response->headers->getCookies())
        ->filter(fn ($cookie): bool => str_starts_with($cookie->getName(), 'remember_'));

    expect($rememberCookies)->toBeEmpty();
});

it('gives the same answer for a wrong password and an unknown email', function (): void {
    Admin::factory()->create(['email' => 'staff@example.com']);

    $wrongPassword = $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'not-it']);
    $unknownEmail = $this->postJson(route('admin.authenticate'), ['email' => 'nobody@example.com', 'password' => 'not-it']);

    $wrongPassword->assertOk()->assertJson(['status' => false, 'message' => 'Invalid credentials']);
    $unknownEmail->assertOk()->assertJson(['status' => false, 'message' => 'Invalid credentials']);
    $this->assertGuest('admin');
    expect(LoginAttempt::query()->where('outcome', LoginAttempt::WRONG_PASSWORD)->count())->toBe(2);
});

it('validates that email and password are present', function (): void {
    $this->postJson(route('admin.authenticate'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

it('locks the account for this address after too many wrong passwords, even for the right password', function (): void {
    Admin::factory()->create(['email' => 'staff@example.com']);

    foreach (range(1, AuthService::MAX_FAILED_ATTEMPTS - 1) as $attempt) {
        $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'wrong-one'])
            ->assertJson(['status' => false]);
    }

    $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'wrong-one'])
        ->assertTooManyRequests()
        ->assertHeader('Retry-After', (string) AuthService::LOCK_SECONDS);

    $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'password'])
        ->assertTooManyRequests();

    $this->assertGuest('admin');
    $this->assertDatabaseHas('login_attempts', ['outcome' => LoginAttempt::LOCKED]);
});

it('counts differently written forms of the same email towards one lock', function (): void {
    Admin::factory()->create(['email' => 'staff@example.com']);

    foreach (['staff@example.com', 'STAFF@example.com', ' Staff@Example.com', 'staff@EXAMPLE.com', 'StAfF@example.com'] as $email) {
        $this->postJson(route('admin.authenticate'), ['email' => $email, 'password' => 'wrong-one']);
    }

    $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'password'])
        ->assertTooManyRequests();
});

it('refuses an inactive admin', function (): void {
    Admin::factory()->inactive()->create(['email' => 'staff@example.com']);

    $this->postJson(route('admin.authenticate'), ['email' => 'staff@example.com', 'password' => 'password'])
        ->assertJson(['status' => false]);

    $this->assertGuest('admin');
    $this->assertDatabaseHas('login_attempts', ['outcome' => LoginAttempt::INACTIVE]);
});

it('signs out from the header link and goes to the sign-in page', function (): void {
    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->get(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest('admin');
});

it('shows the demo login box with Autofill on the local environment only', function (string $environment, bool $visible): void {
    $this->app['env'] = $environment;

    $response = $this->get(route('admin.login'))->assertOk();

    $visible
        ? $response->assertSee('data-action="fill-demo-login"', false)->assertSee(AdminSeeder::DEMO_EMAIL)
        : $response->assertDontSee('fill-demo-login', false)->assertDontSee(AdminSeeder::DEMO_EMAIL);
})->with([
    'local' => ['local', true],
    'production' => ['production', false],
    'staging' => ['staging', false],
]);
