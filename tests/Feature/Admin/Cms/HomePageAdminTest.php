<?php

use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use App\Models\AuditLog;
use App\Models\Banner;
use App\Repositories\GeneralSettingRepository;

/**
 * Admin → Website → Home page: every home page section of one segment, in page order, plus its texts.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.home-page.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the home-page permission', function (): void {
    $this->actingAs(adminWithPermissions(['banner.view']), 'admin')
        ->get(route('admin.home-page.index'))
        ->assertForbidden();
});

it('shows the sections of the chosen segment, including inactive and shared banners', function (): void {
    Banner::factory()->create(['title' => 'Personal hero', 'position' => 'hero', 'segment' => BannerSegmentEnum::Individual]);
    Banner::factory()->create(['title' => 'Paused card', 'position' => 'card', 'segment' => BannerSegmentEnum::Individual, 'status' => StatusEnum::Inactive]);
    Banner::factory()->create(['title' => 'Shared feature', 'position' => 'feature', 'segment' => BannerSegmentEnum::Both]);
    Banner::factory()->create(['title' => 'Company hero', 'position' => 'hero', 'segment' => BannerSegmentEnum::Corporate]);
    $this->actingAs(adminWithPermissions(['home-page.view', 'banner.create', 'banner.update']), 'admin');

    $this->get(route('admin.home-page.index'))
        ->assertOk()
        ->assertSeeInOrder(['Hero banner', 'How can we help?', 'Advice and products', 'Services for every client', 'Feature rows', 'Fraud notice'])
        ->assertSee(['Personal hero', 'Paused card', 'Shared feature', 'Both home pages'])
        ->assertDontSee('Company hero')
        ->assertSee(route('admin.banner.create', ['position' => 'card', 'segment' => 'individual', 'back' => 'home-page']));

    $this->get(route('admin.home-page.index', ['segment' => 'corporate']))
        ->assertOk()
        ->assertSee(['Company hero', 'Shared feature'])
        ->assertDontSee('Personal hero');
});

it('saves the home page texts without touching the contact details', function (): void {
    GeneralSettingRepository::update(['contact_email' => 'help@example.com']);

    $this->actingAs(adminWithPermissions(['home-page.update']), 'admin')
        ->postJson(route('admin.home-page.update'), [
            'help_heading' => 'Where can we help?',
            'products_heading' => 'Our products',
            'fraud_notice' => 'We never ask for your PIN.',
            'contact_email' => 'ignored@example.com',
        ])
        ->assertOk()
        ->assertJsonPath('status', true);

    $config = GeneralSettingRepository::config();
    expect($config['help_heading'])->toBe('Where can we help?')
        ->and($config['products_heading'])->toBe('Our products')
        ->and($config['fraud_notice'])->toBe('We never ask for your PIN.')
        ->and($config['contact_email'])->toBe('help@example.com');
    expect(AuditLog::query()->where('route_name', 'admin.home-page.update')->exists())->toBeTrue();
});

it('validates the home page texts', function (): void {
    $this->actingAs(adminWithPermissions(['home-page.update']), 'admin')
        ->postJson(route('admin.home-page.update'), ['help_heading' => str_repeat('a', 121)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['help_heading']);
});

it('prefills a banner opened from the home page and goes back there after saving', function (): void {
    $this->actingAs(adminWithPermissions(['banner.create']), 'admin');

    $this->get(route('admin.banner.create', ['position' => 'card', 'segment' => 'corporate', 'back' => 'home-page']))
        ->assertOk()
        ->assertSee('<option value="card" selected', false)
        ->assertSee('<option value="corporate" selected', false)
        ->assertSee('name="back" value="home-page"', false);

    $this->postJson(route('admin.banner.store'), [
        'title' => 'Savings card',
        'position' => 'card',
        'segment' => 'corporate',
        'status' => 'active',
        'back' => 'home-page',
        'back_segment' => 'corporate',
    ])->assertOk()->assertJsonPath('redirect_to', route('admin.home-page.index', ['segment' => 'corporate']));
});
