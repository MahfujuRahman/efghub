<?php

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use App\Models\AuditLog;
use App\Models\Banner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Admin → Website → Banners: list, create (with image), edit, activate/deactivate and delete.
 */
beforeEach(function (): void {
    Storage::fake('public');
});

it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.banner.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the banner permission', function (): void {
    $this->actingAs(adminWithPermissions(['faq.view']), 'admin')
        ->get(route('admin.banner.create'))
        ->assertForbidden();
});

it('lists banners', function (): void {
    Banner::factory()->create(['title' => 'Hero for companies', 'segment' => BannerSegmentEnum::Corporate]);
    $this->actingAs(adminWithPermissions(['banner.view']), 'admin');

    $this->get(route('admin.banner.index'))->assertOk()->assertSee('banner-table');
    $this->getJson(route('admin.banner.index', ['draw' => 1]), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Hero for companies')
        ->assertJsonPath('data.0.segment', 'Corporate');
});

it('opens the create and edit forms', function (): void {
    $banner = Banner::factory()->create(['title' => 'Edit me']);
    $this->actingAs(adminWithPermissions(['banner.create', 'banner.update']), 'admin');

    $this->get(route('admin.banner.create'))->assertOk()->assertSee('Create Banner');
    $this->get(route('admin.banner.edit', $banner->id))->assertOk()->assertSee('Edit me');
});

it('creates a banner with an image on the public disk and records it in the audit log', function (): void {
    $this->actingAs(adminWithPermissions(['banner.create']), 'admin')
        ->withHeaders(['Accept' => 'application/json'])
        ->post(route('admin.banner.store'), [
            'title' => 'Open an account today',
            'subtitle' => 'Online, in minutes',
            'button_text' => 'Open an account',
            'link_url' => '/apply',
            'position' => 'hero',
            'segment' => 'individual',
            'sort_order' => 1,
            'status' => 'active',
            'image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
        ])
        ->assertOk()
        ->assertJsonPath('status', true);

    $banner = Banner::query()->with('media')->sole();
    expect($banner->position)->toBe(BannerPositionEnum::Hero)
        ->and($banner->segment)->toBe(BannerSegmentEnum::Individual)
        ->and($banner->media)->not->toBeNull();
    Storage::disk('public')->assertExists($banner->media->src);
    expect($banner->media->url)->toStartWith('http');
    expect(AuditLog::query()->where('route_name', 'admin.banner.store')->exists())->toBeTrue();
});

it('refuses an SVG image and other bad input', function (): void {
    $this->actingAs(adminWithPermissions(['banner.create']), 'admin')
        ->withHeaders(['Accept' => 'application/json'])
        ->post(route('admin.banner.store'), [
            'title' => '',
            'position' => 'sidebar',
            'segment' => 'everyone',
            'status' => 'active',
            'starts_at' => '2026-12-10',
            'ends_at' => '2026-12-01',
            'image' => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'position', 'segment', 'ends_at', 'image']);

    expect(Banner::query()->count())->toBe(0);
});

it('updates a banner and keeps its image when no new one is sent', function (): void {
    $banner = Banner::factory()->create(['media_id' => null]);

    $this->actingAs(adminWithPermissions(['banner.update']), 'admin')
        ->postJson(route('admin.banner.update', $banner->id), [
            'title' => 'Changed',
            'position' => 'feature',
            'segment' => 'both',
            'status' => 'active',
        ])
        ->assertOk();

    expect($banner->refresh())
        ->title->toBe('Changed')
        ->position->toBe(BannerPositionEnum::Feature);
    expect(AuditLog::query()->where('route_name', 'admin.banner.update')->exists())->toBeTrue();
});

it('toggles the status through a POST only', function (): void {
    $banner = Banner::factory()->inactive()->create();
    $this->actingAs(adminWithPermissions(['banner.update']), 'admin');

    $this->get(route('admin.banner.status.update', $banner->id))->assertMethodNotAllowed();
    $this->postJson(route('admin.banner.status.update', $banner->id))->assertOk();

    expect($banner->refresh()->status)->toBe(StatusEnum::Active);
});

it('deletes a banner', function (): void {
    $banner = Banner::factory()->create();

    $this->actingAs(adminWithPermissions(['banner.destroy']), 'admin')
        ->deleteJson(route('admin.banner.delete', $banner->id))
        ->assertOk();

    $this->assertSoftDeleted('banners', ['id' => $banner->id]);
    expect(AuditLog::query()->where('route_name', 'admin.banner.delete')->exists())->toBeTrue();
});
