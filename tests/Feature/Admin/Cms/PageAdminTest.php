<?php

use App\Enums\PageStatusEnum;
use App\Models\AuditLog;
use App\Models\Page;

/**
 * Admin → Website → Pages: list, create, edit, publish/unpublish and delete, each behind its permission and audited.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.page.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the page permission', function (): void {
    $this->actingAs(adminWithPermissions(['dashboard.view']), 'admin')
        ->get(route('admin.page.index'))
        ->assertForbidden();

    $this->postJson(route('admin.page.store'), ['title' => 'About', 'status' => 'draft'])->assertForbidden();
    expect(Page::query()->count())->toBe(0);
});

it('lists pages in the DataTable', function (): void {
    Page::factory()->create(['title' => 'About the company', 'slug' => 'about']);

    $this->actingAs(adminWithPermissions(['page.view']), 'admin')
        ->get(route('admin.page.index'))
        ->assertOk()
        ->assertSee('page-table');

    $this->getJson(route('admin.page.index', ['draw' => 1]), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 1)
        ->assertJsonPath('data.0.title', 'About the company');
});

it('opens the create and edit forms', function (): void {
    $page = Page::factory()->create(['title' => 'Security', 'slug' => 'security']);
    $this->actingAs(adminWithPermissions(['page.create', 'page.update']), 'admin');

    $this->get(route('admin.page.create'))->assertOk()->assertSee('Website pages')->assertSee('data-quill', false);
    $this->get(route('admin.page.edit', $page->id))->assertOk()->assertSee('Security');
});

it('creates a page with cleaned content and records it in the audit log', function (): void {
    $admin = adminWithPermissions(['page.create']);

    $this->actingAs($admin, 'admin')
        ->postJson(route('admin.page.store'), [
            'title' => 'Privacy policy',
            'slug' => 'privacy',
            'content' => '<h2>Your data</h2><p onclick="steal()">Hi</p><img src="x" onerror="alert(1)"><script>alert(1)</script>',
            'status' => 'published',
        ])
        ->assertOk()
        ->assertJsonPath('status', true)
        ->assertJsonPath('redirect_to', route('admin.page.index'));

    $page = Page::query()->sole();
    expect($page->slug)->toBe('privacy')
        ->and($page->status)->toBe(PageStatusEnum::Published)
        ->and($page->created_by)->toBe($admin->id)
        ->and($page->content)->toContain('<h2>Your data</h2>')
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('onerror');

    expect(AuditLog::query()->where('route_name', 'admin.page.store')->where('admin_id', $admin->id)->exists())->toBeTrue();
});

it('validates the page form', function (): void {
    Page::factory()->create(['slug' => 'terms']);

    $this->actingAs(adminWithPermissions(['page.create']), 'admin')
        ->postJson(route('admin.page.store'), ['title' => '', 'slug' => 'Bad Address!', 'status' => 'live'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'slug', 'status']);

    $this->postJson(route('admin.page.store'), ['title' => 'Terms', 'slug' => 'terms', 'status' => 'draft'])
        ->assertJsonValidationErrors(['slug']);
});

it('updates a page', function (): void {
    $admin = adminWithPermissions(['page.update']);
    $page = Page::factory()->draft()->create(['title' => 'Old', 'slug' => 'about']);

    $this->actingAs($admin, 'admin')
        ->postJson(route('admin.page.update', $page->id), ['title' => 'About us', 'slug' => 'about', 'content' => '<p>New</p>', 'status' => 'published'])
        ->assertOk()
        ->assertJsonPath('status', true);

    expect($page->refresh())
        ->title->toBe('About us')
        ->content->toBe('<p>New</p>')
        ->status->toBe(PageStatusEnum::Published)
        ->updated_by->toBe($admin->id);
    expect(AuditLog::query()->where('route_name', 'admin.page.update')->exists())->toBeTrue();
});

it('publishes and unpublishes a page through a POST status change only', function (): void {
    $page = Page::factory()->draft()->create();
    $this->actingAs(adminWithPermissions(['page.update']), 'admin');

    $this->get(route('admin.page.status.update', $page->id))->assertMethodNotAllowed();

    $this->postJson(route('admin.page.status.update', $page->id))->assertOk()->assertJsonPath('status', true);
    expect($page->refresh()->status)->toBe(PageStatusEnum::Published);

    $this->postJson(route('admin.page.status.update', $page->id))->assertOk();
    expect($page->refresh()->status)->toBe(PageStatusEnum::Draft);
    expect(AuditLog::query()->where('route_name', 'admin.page.status.update')->count())->toBe(2);
});

it('deletes a page and frees its address', function (): void {
    $page = Page::factory()->create(['slug' => 'about']);

    $this->actingAs(adminWithPermissions(['page.update']), 'admin')
        ->deleteJson(route('admin.page.delete', $page->id))
        ->assertForbidden();

    $this->actingAs(adminWithPermissions(['page.destroy']), 'admin')
        ->deleteJson(route('admin.page.delete', $page->id))
        ->assertOk()
        ->assertJsonPath('status', true);

    $this->assertSoftDeleted('pages', ['id' => $page->id]);
    expect(Page::withTrashed()->find($page->id)->slug)->toBe('about--deleted-'.$page->id);
    expect(AuditLog::query()->where('route_name', 'admin.page.delete')->exists())->toBeTrue();
});
