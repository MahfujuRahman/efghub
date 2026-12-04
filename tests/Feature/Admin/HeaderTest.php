<?php

use App\Enums\PageStatusEnum;
use App\Models\ContactMessage;
use App\Models\Page;

it('keeps the header endpoints behind the admin sign-in', function (): void {
    $this->get(route('admin.header.alerts'))->assertRedirect(route('admin.login'));
    $this->get(route('admin.header.search', ['q' => 'abc']))->assertRedirect(route('admin.login'));
});

it('counts the work waiting for the admin in the bell', function (): void {
    ContactMessage::factory()->count(2)->create();
    ContactMessage::factory()->create(['handled_at' => now()]);
    Page::factory()->create(['status' => PageStatusEnum::Draft]);

    $this->actingAs(adminWithPermissions(['contact-message.view', 'page.view']), 'admin')
        ->getJson(route('admin.header.alerts'))
        ->assertOk()
        ->assertJsonPath('total', 3)
        ->assertJsonPath('items.0.key', 'messages')
        ->assertJsonPath('items.0.count', 2)
        ->assertJsonPath('items.1.key', 'draft-pages')
        ->assertJsonPath('items.1.count', 1);
});

it('lists only the bell items the admin may open', function (): void {
    ContactMessage::factory()->create();
    Page::factory()->create(['status' => PageStatusEnum::Draft]);

    $this->actingAs(adminWithPermissions(['page.view']), 'admin')
        ->getJson(route('admin.header.alerts'))
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.key', 'draft-pages');
});

it('searches admin screens and website records together', function (): void {
    Page::factory()->create(['title' => 'Privacy policy', 'slug' => 'privacy']);
    ContactMessage::factory()->create(['subject' => 'Privacy question']);

    $groups = $this->actingAs(adminWithPermissions(['dashboard.view', 'page.view', 'page.update', 'contact-message.view']), 'admin')
        ->getJson(route('admin.header.search', ['q' => 'privacy']))
        ->assertOk()
        ->json('groups');

    expect(collect($groups)->pluck('label')->all())->toBe(['Screens', 'Pages', 'Contact messages'])
        ->and($groups[1]['rows'][0]['title'])->toBe('Privacy policy')
        ->and($groups[2]['rows'][0]['title'])->toBe('Privacy question');
});

it('never searches records the admin may not open', function (): void {
    Page::factory()->create(['title' => 'Privacy policy']);
    ContactMessage::factory()->create(['subject' => 'Privacy question']);

    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->getJson(route('admin.header.search', ['q' => 'privacy']))
        ->assertOk()
        ->assertExactJson(['groups' => []]);
});

it('finds admin screens by the words people type for them', function (): void {
    $groups = $this->actingAs(adminWithPermissions(['branding.view']), 'admin')
        ->getJson(route('admin.header.search', ['q' => 'logo']))
        ->assertOk()
        ->json('groups');

    expect($groups)->toHaveCount(1)
        ->and($groups[0]['label'])->toBe('Screens')
        ->and($groups[0]['rows'][0]['title'])->toBe('Branding');
});

it('ignores search terms that are too short and treats wildcards as plain text', function (): void {
    Page::factory()->create(['title' => 'Privacy policy']);
    $admin = adminWithPermissions(['page.update']);

    $this->actingAs($admin, 'admin')->getJson(route('admin.header.search', ['q' => 'p']))->assertExactJson(['groups' => []]);
    $this->actingAs($admin, 'admin')->getJson(route('admin.header.search', ['q' => '%%']))->assertExactJson(['groups' => []]);
});
