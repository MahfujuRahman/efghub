<?php

use App\Enums\StatusEnum;
use App\Models\User;

it('redirects a guest from the dashboard to the admin sign-in page', function (): void {
    $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
});

it('does not let a signed-in customer into the admin portal', function (): void {
    $this->actingAs(User::factory()->create(), 'web')
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));
});

it('returns 403 to an admin without the dashboard permission', function (): void {
    $this->actingAs(adminWithPermissions(), 'admin')
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('shows the dashboard to an admin with the dashboard permission', function (): void {
    $admin = adminWithPermissions(['dashboard.view']);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee($admin->name);
});

it('lets a Super Administrator through every permission check', function (): void {
    $this->actingAs(superAdmin(), 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk();
});

it('signs out an admin whose account was made inactive', function (): void {
    $admin = adminWithPermissions(['dashboard.view']);
    $admin->update(['status' => StatusEnum::Inactive]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest('admin');
});

it('signs out an admin after the idle timeout', function (): void {
    $admin = adminWithPermissions(['dashboard.view']);

    $this->actingAs($admin, 'admin')
        ->withSession([
            'admin_login_at' => now()->subMinutes(40)->getTimestamp(),
            'last_activity' => now()->subMinutes(31)->getTimestamp(),
        ])
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest('admin');
});

it('signs out an admin whose session is older than the maximum age', function (): void {
    $admin = adminWithPermissions(['dashboard.view']);

    $this->actingAs($admin, 'admin')
        ->withSession([
            'admin_login_at' => now()->subHours(13)->getTimestamp(),
            'last_activity' => now()->getTimestamp(),
        ])
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest('admin');
});

it('answers 401 JSON when an AJAX request comes from an inactive admin', function (): void {
    $admin = adminWithPermissions(['dashboard.view']);
    $admin->update(['status' => StatusEnum::Inactive]);

    $this->actingAs($admin, 'admin')
        ->getJson(route('admin.dashboard'))
        ->assertUnauthorized()
        ->assertJson(['status' => false]);
});
