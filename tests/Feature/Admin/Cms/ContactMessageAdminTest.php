<?php

use App\Models\AuditLog;
use App\Models\ContactMessage;

/**
 * Admin → Website → Contact messages: list, read and mark handled.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.contact-message.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the contact-message permission', function (): void {
    $message = ContactMessage::factory()->create();

    $this->actingAs(adminWithPermissions(['contact-message.view']), 'admin')
        ->postJson(route('admin.contact-message.mark-handled', $message->id))
        ->assertForbidden();

    expect($message->refresh()->handled_at)->toBeNull();
});

it('lists messages and filters open ones', function (): void {
    ContactMessage::factory()->create(['subject' => 'Open question']);
    ContactMessage::factory()->handled()->create(['subject' => 'Done question']);
    $this->actingAs(adminWithPermissions(['contact-message.view']), 'admin');

    $this->get(route('admin.contact-message.index'))->assertOk()->assertSee('contact-message-table');
    $this->getJson(route('admin.contact-message.index', ['draw' => 1, 'handled' => 'open']), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.subject', 'Open question');
});

it('shows a message with the visitor text escaped', function (): void {
    $message = ContactMessage::factory()->create(['message' => '<script>alert(1)</script>Hello']);

    $this->actingAs(adminWithPermissions(['contact-message.view']), 'admin')
        ->get(route('admin.contact-message.show', $message->id))
        ->assertOk()
        ->assertSee($message->subject)
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false);
});

it('marks a message handled by the signed-in admin through a POST, audited', function (): void {
    $admin = adminWithPermissions(['contact-message.update']);
    $message = ContactMessage::factory()->create();

    $this->actingAs($admin, 'admin');
    $this->get(route('admin.contact-message.mark-handled', $message->id))->assertMethodNotAllowed();

    $this->postJson(route('admin.contact-message.mark-handled', $message->id))
        ->assertOk()
        ->assertJsonPath('status', true);

    expect($message->refresh())
        ->handled_at->not->toBeNull()
        ->handled_by->toBe($admin->id);
    expect(AuditLog::query()->where('route_name', 'admin.contact-message.mark-handled')->exists())->toBeTrue();
});
