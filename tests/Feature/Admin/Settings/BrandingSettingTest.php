<?php

use App\Models\AuditLog;
use App\Repositories\BrandingSettingRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Admin → Settings → Branding: site name, logo and favicon (served to the website by GET /api/v1/branding).
 */
beforeEach(function (): void {
    Storage::fake('public');
});

it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.branding.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the branding permission', function (): void {
    $this->actingAs(adminWithPermissions(['branding.view']), 'admin')
        ->postJson(route('admin.branding.update'), ['site_name' => 'New name'])
        ->assertForbidden();
});

it('shows the branding page with the default site name', function (): void {
    $this->actingAs(adminWithPermissions(['branding.view']), 'admin')
        ->get(route('admin.branding.index'))
        ->assertOk()
        ->assertSee((string) config('app.name'))
        ->assertSee('You can view these settings');
});

it('saves the site name, logo and favicon and records it in the audit log', function (): void {
    $this->actingAs(adminWithPermissions(['branding.update']), 'admin')
        ->withHeaders(['Accept' => 'application/json'])
        ->post(route('admin.branding.update'), [
            'site_name' => 'Example Finance',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            'favicon' => UploadedFile::fake()->image('favicon.png', 32, 32),
        ])
        ->assertOk()
        ->assertJsonPath('status', true);

    $branding = BrandingSettingRepository::config();
    expect($branding['site_name'])->toBe('Example Finance')
        ->and($branding['logo'])->not->toBeNull()
        ->and($branding['favicon'])->not->toBeNull();
    Storage::disk('public')->assertExists($branding['logo']->src);
    expect(AuditLog::query()->where('route_name', 'admin.branding.update')->exists())->toBeTrue();

    $this->deleteJson(route('admin.branding.remove-logo'))->assertOk();
    expect(BrandingSettingRepository::config()['logo'])->toBeNull();
});

it('refuses an SVG logo', function (): void {
    $this->actingAs(adminWithPermissions(['branding.update']), 'admin')
        ->withHeaders(['Accept' => 'application/json'])
        ->post(route('admin.branding.update'), [
            'site_name' => 'Example Finance',
            'logo' => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['logo']);
});
