<?php

use App\Models\AuditLog;
use App\Models\SeoMeta;

/**
 * Admin → Website → SEO: list, create, edit and delete the SEO meta of each website route.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.seo-meta.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the seo-meta permission', function (): void {
    $seoMeta = SeoMeta::factory()->create();

    $this->actingAs(adminWithPermissions(['seo-meta.view']), 'admin')
        ->postJson(route('admin.seo-meta.update', $seoMeta->id), ['page_key' => 'home'])
        ->assertForbidden();
});

it('lists SEO meta and opens the forms', function (): void {
    $seoMeta = SeoMeta::factory()->create(['page_key' => 'contact', 'meta_title' => 'Contact us']);
    $this->actingAs(adminWithPermissions(['seo-meta.view', 'seo-meta.create', 'seo-meta.update']), 'admin');

    $this->get(route('admin.seo-meta.index'))->assertOk()->assertSee('seo-meta-table');
    $this->getJson(route('admin.seo-meta.index', ['draw' => 1]), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('data.0.page_key', 'contact');
    $this->get(route('admin.seo-meta.create'))->assertOk();
    $this->get(route('admin.seo-meta.edit', $seoMeta->id))->assertOk()->assertSee('Contact us');
});

it('creates, updates and deletes SEO meta, all audited', function (): void {
    $this->actingAs(adminWithPermissions(['seo-meta.create', 'seo-meta.update', 'seo-meta.destroy']), 'admin');

    $this->postJson(route('admin.seo-meta.store'), ['page_key' => 'security', 'meta_title' => 'Security', 'meta_description' => 'How we protect you'])
        ->assertOk()
        ->assertJsonPath('status', true);
    $seoMeta = SeoMeta::query()->sole();

    $this->postJson(route('admin.seo-meta.update', $seoMeta->id), ['page_key' => 'security', 'meta_title' => 'Your security', 'canonical_url' => 'https://example.com/security'])
        ->assertOk();
    expect($seoMeta->refresh())
        ->meta_title->toBe('Your security')
        ->meta_description->toBeNull()
        ->canonical_url->toBe('https://example.com/security');

    $this->deleteJson(route('admin.seo-meta.delete', $seoMeta->id))->assertOk();
    expect(SeoMeta::query()->count())->toBe(0);

    expect(AuditLog::query()->whereIn('route_name', ['admin.seo-meta.store', 'admin.seo-meta.update', 'admin.seo-meta.delete'])->count())->toBe(3);
});

it('validates the page key and canonical address', function (): void {
    SeoMeta::factory()->create(['page_key' => 'home']);

    $this->actingAs(adminWithPermissions(['seo-meta.create']), 'admin')
        ->postJson(route('admin.seo-meta.store'), ['page_key' => 'home', 'canonical_url' => 'not a url'])
        ->assertJsonValidationErrors(['page_key', 'canonical_url']);

    $this->postJson(route('admin.seo-meta.store'), ['page_key' => 'Not Valid'])
        ->assertJsonValidationErrors(['page_key']);
});
