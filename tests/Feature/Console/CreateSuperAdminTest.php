<?php

use App\Models\Admin;
use App\Models\AuditLog;

it('creates the first Super Administrator and records it in the audit log', function (): void {
    $this->artisan('admin:create-super-admin', ['--name' => 'Owner', '--email' => 'Owner@Example.com'])
        ->expectsQuestion('Password (at least 12 characters, upper and lower case, a number and a symbol)', 'Very-Strong-Pass1')
        ->expectsQuestion('Repeat the password', 'Very-Strong-Pass1')
        ->assertSuccessful();

    $admin = Admin::query()->where('email', 'owner@example.com')->sole();

    expect($admin->isSuperAdmin())->toBeTrue()
        ->and($admin->isActive())->toBeTrue()
        ->and(AuditLog::query()->where('action', 'admin.super_admin_created')->where('subject_id', $admin->id)->exists())->toBeTrue();
});

it('refuses to create a second Super Administrator', function (): void {
    superAdmin();

    $this->artisan('admin:create-super-admin', ['--name' => 'Other', '--email' => 'other@example.com'])
        ->assertFailed();

    expect(Admin::query()->where('email', 'other@example.com')->exists())->toBeFalse();
});

it('rejects a weak password', function (): void {
    $this->artisan('admin:create-super-admin', ['--name' => 'Owner', '--email' => 'owner@example.com'])
        ->expectsQuestion('Password (at least 12 characters, upper and lower case, a number and a symbol)', 'short')
        ->expectsQuestion('Repeat the password', 'short')
        ->assertFailed();

    expect(Admin::query()->count())->toBe(0);
});

it('rejects passwords that do not match', function (): void {
    $this->artisan('admin:create-super-admin', ['--name' => 'Owner', '--email' => 'owner@example.com'])
        ->expectsQuestion('Password (at least 12 characters, upper and lower case, a number and a symbol)', 'Very-Strong-Pass1')
        ->expectsQuestion('Repeat the password', 'Very-Strong-Pass2')
        ->assertFailed();

    expect(Admin::query()->count())->toBe(0);
});
