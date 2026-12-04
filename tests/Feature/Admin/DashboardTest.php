<?php

use App\Enums\PageStatusEnum;
use App\Enums\StatusEnum;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\LoginAttempt;
use App\Models\Page;
use App\Repositories\AuditLogRepository;
use App\Repositories\LoginAttemptRepository;
use Spatie\Permission\Models\Permission;

it('shows real content figures to an admin who may open them', function (): void {
    Page::factory()->count(3)->create(['status' => PageStatusEnum::Published]);
    Page::factory()->create(['status' => PageStatusEnum::Draft]);
    Faq::factory()->count(2)->create(['status' => StatusEnum::Active]);
    Banner::factory()->create(['status' => StatusEnum::Inactive]);
    ContactMessage::factory()->count(2)->create();

    $this->actingAs(adminWithPermissions(['dashboard.view', 'page.view', 'faq.view', 'banner.view', 'contact-message.view']), 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Published pages', '3', '1 draft'])
        ->assertSee('Active FAQs')
        ->assertSee('1 inactive')
        ->assertSee('Messages to answer')
        ->assertSee('Messages received');
});

it('hides every block the role has no permission for', function (): void {
    ContactMessage::factory()->create(['subject' => 'Secret enquiry']);

    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Nothing on the dashboard for your role')
        ->assertDontSee('Secret enquiry')
        ->assertDontSee('Messages received')
        ->assertDontSee('Recent activity')
        ->assertDontSee('Sign-in information');
});

it('shows recent messages, activity and sign-ins to those allowed to see them', function (): void {
    $admin = adminWithPermissions(['dashboard.view', 'contact-message.view']);
    // The audit-log and login-attempt screens come in a later phase, so their permissions are not synced from routes yet.
    $admin->givePermissionTo(Permission::findOrCreate('audit-log.view', 'admin'), Permission::findOrCreate('login-attempt.view', 'admin'));
    ContactMessage::factory()->create(['name' => 'Jane Visitor', 'subject' => 'Opening hours']);
    AuditLogRepository::record(action: 'admin.faq.status.update', admin: $admin);
    LoginAttemptRepository::record(LoginAttempt::GUARD_ADMIN, 'staff@example.com', LoginAttempt::SUCCESS, '203.0.113.9', 'Mozilla/5.0 Chrome/120.0 Safari/537.36');

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Jane Visitor')
        ->assertSee('Opening hours')
        ->assertSee('Changed the status of FAQ')
        ->assertSee('staff@example.com')
        ->assertSee('203.0.113.9')
        ->assertSee('Chrome');
});

it('applies the saved theme and sidebar state before the page paints', function (): void {
    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('assets/admin/js/admin-theme.js', false)
        ->assertSee('data-action="toggle-theme"', false)
        ->assertSee('data-admin-search', false);
});
