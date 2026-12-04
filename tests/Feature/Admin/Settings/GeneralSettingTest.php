<?php

use App\Models\AuditLog;
use App\Repositories\GeneralSettingRepository;

/**
 * Admin → Settings → General: public contact and company details (served by GET /api/v1/settings/general).
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.general-setting.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the general-setting permission', function (): void {
    $this->actingAs(adminWithPermissions(['branding.view']), 'admin')
        ->get(route('admin.general-setting.index'))
        ->assertForbidden();
});

it('shows the general settings page', function (): void {
    $this->actingAs(adminWithPermissions(['general-setting.view', 'general-setting.update']), 'admin')
        ->get(route('admin.general-setting.index'))
        ->assertOk()
        ->assertSee('Company disclosure')
        ->assertDontSee('Fraud notice');
});

it('saves the general settings and records it in the audit log', function (): void {
    GeneralSettingRepository::updateHome(['help_heading' => 'Where can we help?', 'fraud_notice' => 'Never share your PIN.']);

    $this->actingAs(adminWithPermissions(['general-setting.update']), 'admin')
        ->postJson(route('admin.general-setting.update'), [
            'contact_email' => 'help@example.com',
            'contact_phone' => '+41 00 000 00 00',
            'address' => 'Street 1, 8000 City',
            'office_hours' => 'Mon–Fri 09:00–17:00',
            'company_disclosure' => 'Example Ltd is not a bank.',
            'help_heading' => 'Ignored here',
            'social_links' => ['linkedin' => 'https://linkedin.com/company/example', 'x' => null, 'facebook' => null],
        ])
        ->assertOk()
        ->assertJsonPath('status', true);

    expect(GeneralSettingRepository::config())->toBe([
        'contact_email' => 'help@example.com',
        'contact_phone' => '+41 00 000 00 00',
        'address' => 'Street 1, 8000 City',
        'office_hours' => 'Mon–Fri 09:00–17:00',
        'company_disclosure' => 'Example Ltd is not a bank.',
        'fraud_notice' => 'Never share your PIN.',
        'help_heading' => 'Where can we help?',
        'products_heading' => null,
        'services_heading' => null,
        'fraud_heading' => null,
        'fraud_link_label' => null,
        'social_links' => ['linkedin' => 'https://linkedin.com/company/example', 'x' => null, 'facebook' => null],
    ]);
    expect(AuditLog::query()->where('route_name', 'admin.general-setting.update')->exists())->toBeTrue();
});

it('validates the general settings', function (): void {
    $this->actingAs(adminWithPermissions(['general-setting.update']), 'admin')
        ->postJson(route('admin.general-setting.update'), [
            'contact_email' => 'not-an-email',
            'social_links' => ['x' => 'javascript:alert(1)'],
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['contact_email', 'social_links.x']);
});
