<?php

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\FaqCategoryEnum;
use App\Enums\MenuLocationEnum;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Media;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\SeoMeta;
use App\Repositories\BrandingSettingRepository;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * The public website API (docs/api/cms.md): exact shapes, only live content, 404 envelopes and the contact form.
 */
it('returns the branding with null image urls by default', function (): void {
    $this->getJson('/api/v1/branding')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => ['site_name' => config('app.name'), 'logo_url' => null, 'favicon_url' => null],
        ]);
});

it('returns absolute logo and favicon urls once uploaded', function (): void {
    Storage::fake('public');
    BrandingSettingRepository::update(['site_name' => 'Example Finance'], UploadedFile::fake()->image('logo.png'), UploadedFile::fake()->image('favicon.png', 32, 32));

    $data = $this->getJson('/api/v1/branding')->assertOk()->json('data');

    expect($data['site_name'])->toBe('Example Finance')
        ->and($data['logo_url'])->toStartWith('http')
        ->and($data['favicon_url'])->toStartWith('http');
});

it('returns the general settings', function (): void {
    GeneralSettingRepository::update([
        'contact_email' => 'support@example.com',
        'contact_phone' => '+41 00 000 00 00',
        'address' => 'Street 1, 8000 City, Country',
        'office_hours' => 'Mon–Fri 09:00–17:00',
        'company_disclosure' => 'Company legal name is not a bank.',
        'social_links' => ['linkedin' => 'https://linkedin.com/x', 'x' => null, 'facebook' => null],
    ]);
    GeneralSettingRepository::updateHome(['fraud_notice' => 'We will never ask for your password.']);

    $this->getJson('/api/v1/settings/general')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => [
                'contact_email' => 'support@example.com',
                'contact_phone' => '+41 00 000 00 00',
                'address' => 'Street 1, 8000 City, Country',
                'office_hours' => 'Mon–Fri 09:00–17:00',
                'company_disclosure' => 'Company legal name is not a bank.',
                'fraud_notice' => 'We will never ask for your password.',
                'help_heading' => null,
                'products_heading' => null,
                'services_heading' => null,
                'fraud_heading' => null,
                'fraud_link_label' => null,
                'social_links' => ['linkedin' => 'https://linkedin.com/x', 'x' => null, 'facebook' => null],
            ],
        ]);
});

it('returns the active menu links grouped by location, every location present', function (): void {
    MenuItem::factory()->create(['location' => MenuLocationEnum::IndividualHelp, 'label' => 'Second', 'url' => '/faq', 'icon' => 'question', 'sort_order' => 2]);
    MenuItem::factory()->create(['location' => MenuLocationEnum::IndividualHelp, 'label' => 'First', 'url' => '/apply', 'icon' => 'user', 'sort_order' => 1]);
    MenuItem::factory()->inactive()->create(['location' => MenuLocationEnum::FooterLegal, 'label' => 'Hidden']);

    $response = $this->getJson('/api/v1/menus')->assertOk()->assertJsonPath('success', true);

    expect(array_keys($response->json('data')))->toBe(MenuLocationEnum::getValuesForMigration())
        ->and($response->json('data.individual_help'))->toBe([
            ['label' => 'First', 'url' => '/apply', 'icon' => 'user'],
            ['label' => 'Second', 'url' => '/faq', 'icon' => 'question'],
        ])
        ->and($response->json('data.footer_legal'))->toBe([]);
});

it('returns a published page with cleaned content', function (): void {
    $this->travelTo(now()->setDate(2026, 12, 4)->setTime(10, 0));
    $page = Page::factory()->create(['title' => 'About the company', 'slug' => 'about', 'content' => '<p>Hi</p><script>alert(1)</script>']);

    $this->getJson('/api/v1/pages/about')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => [
                'id' => $page->id,
                'title' => 'About the company',
                'slug' => 'about',
                'content' => '<p>Hi</p>',
                'updated_at' => '2026-12-04T10:00:00Z',
            ],
        ]);
});

it('answers 404 for a draft or missing page', function (): void {
    Page::factory()->draft()->create(['slug' => 'terms']);

    foreach (['/api/v1/pages/terms', '/api/v1/pages/nothing-here'] as $url) {
        $this->getJson($url)
            ->assertNotFound()
            ->assertExactJson(['success' => false, 'message' => 'Page not found.', 'errors' => []]);
    }
});

it('returns active FAQs ordered by sort order, optionally by category', function (): void {
    $second = Faq::factory()->create(['category' => FaqCategoryEnum::Security, 'sort_order' => 2, 'question' => 'Second?', 'answer' => '<p>B</p>']);
    $first = Faq::factory()->create(['category' => FaqCategoryEnum::Security, 'sort_order' => 1, 'question' => 'First?', 'answer' => '<p>A</p>']);
    Faq::factory()->create(['category' => FaqCategoryEnum::Deposits, 'sort_order' => 0]);
    Faq::factory()->inactive()->create(['category' => FaqCategoryEnum::Security, 'sort_order' => 0]);

    $this->getJson('/api/v1/faqs?category=security')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => [
                ['id' => $first->id, 'question' => 'First?', 'answer' => '<p>A</p>', 'category' => 'security'],
                ['id' => $second->id, 'question' => 'Second?', 'answer' => '<p>B</p>', 'category' => 'security'],
            ],
        ]);

    $this->getJson('/api/v1/faqs')->assertOk()->assertJsonCount(3, 'data');
});

it('returns live banners in order with the contract shape', function (): void {
    Storage::fake('public');
    Storage::disk('public')->put('media/banner/hero.jpg', 'image');
    $media = Media::factory()->create(['src' => 'media/banner/hero.jpg']);

    $banner = Banner::factory()->create([
        'title' => 'Open an account', 'subtitle' => 'In minutes', 'button_text' => 'Open an account', 'link_url' => '/apply',
        'media_id' => $media->id, 'position' => BannerPositionEnum::Hero, 'segment' => BannerSegmentEnum::Both, 'sort_order' => 1,
    ]);
    Banner::factory()->inactive()->create(['position' => BannerPositionEnum::Hero]);
    Banner::factory()->expired()->create(['position' => BannerPositionEnum::Hero]);
    Banner::factory()->scheduled()->create(['position' => BannerPositionEnum::Hero]);
    Banner::factory()->create(['position' => BannerPositionEnum::Feature]);

    $this->getJson('/api/v1/banners?position=hero')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => [[
                'id' => $banner->id,
                'title' => 'Open an account',
                'subtitle' => 'In minutes',
                'button_text' => 'Open an account',
                'link_url' => '/apply',
                'image_url' => asset(Storage::disk('public')->url('media/banner/hero.jpg')),
                'position' => 'hero',
                'segment' => 'both',
                'sort_order' => 1,
            ]],
        ]);
});

it('returns banners of the asked segment and the ones shown to both', function (): void {
    $individual = Banner::factory()->create(['segment' => BannerSegmentEnum::Individual, 'sort_order' => 1]);
    $both = Banner::factory()->create(['segment' => BannerSegmentEnum::Both, 'sort_order' => 2]);
    Banner::factory()->create(['segment' => BannerSegmentEnum::Corporate, 'sort_order' => 0]);

    $ids = collect($this->getJson('/api/v1/banners?position=hero&segment=individual')->assertOk()->json('data'))->pluck('id')->all();

    expect($ids)->toBe([$individual->id, $both->id]);
});

it('returns the SEO meta of a page key, or a 404 envelope', function (): void {
    SeoMeta::factory()->create(['page_key' => 'home', 'meta_title' => 'Home', 'meta_description' => 'Welcome', 'canonical_url' => null]);

    $this->getJson('/api/v1/seo-meta/home')
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => '',
            'data' => ['page_key' => 'home', 'meta_title' => 'Home', 'meta_description' => 'Welcome', 'canonical_url' => null],
        ]);

    $this->getJson('/api/v1/seo-meta/unknown')
        ->assertNotFound()
        ->assertExactJson(['success' => false, 'message' => 'SEO meta not found.', 'errors' => []]);
});

it('stores a contact message', function (): void {
    $this->postJson('/api/v1/contact', [
        'name' => 'Jane Visitor',
        'email' => 'jane@example.com',
        'phone' => '+41 00 000 00 00',
        'subject' => 'Opening an account',
        'message' => 'How long does it take?',
    ])
        ->assertCreated()
        ->assertExactJson(['success' => true, 'message' => 'Thank you. We will get back to you shortly.', 'data' => null]);

    expect(ContactMessage::query()->sole())
        ->email->toBe('jane@example.com')
        ->ip_address->toBe('127.0.0.1')
        ->handled_at->toBeNull();
});

it('validates the contact form', function (): void {
    $this->postJson('/api/v1/contact', ['name' => str_repeat('a', 121), 'email' => 'nope', 'phone' => str_repeat('1', 31), 'message' => str_repeat('a', 5001)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone', 'subject', 'message']);

    expect(ContactMessage::query()->count())->toBe(0);
});

it('allows five contact messages a minute per IP', function (): void {
    $body = ['name' => 'Jane', 'email' => 'jane@example.com', 'subject' => 'Hi', 'message' => 'Hello'];

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/contact', $body)->assertCreated();
    }

    $this->postJson('/api/v1/contact', $body)->assertTooManyRequests();
    expect(ContactMessage::query()->count())->toBe(5);
});

it('keeps the signed-in /me route behind sanctum', function (): void {
    $this->getJson('/api/v1/me')->assertUnauthorized();
});

it('ignores array query parameters instead of failing', function (string $url): void {
    $this->getJson($url)->assertOk()->assertJson(['success' => true]);
})->with([
    '/api/v1/faqs?category[]=x',
    '/api/v1/banners?position[]=x',
    '/api/v1/banners?segment[]=x',
]);

it('returns the card banners of a segment and the ones for both, apart from hero and feature banners', function (): void {
    Banner::factory()->create(['title' => 'For everyone', 'position' => BannerPositionEnum::Card, 'segment' => BannerSegmentEnum::Both, 'sort_order' => 2]);
    Banner::factory()->create(['title' => 'For companies only', 'position' => BannerPositionEnum::Card, 'segment' => BannerSegmentEnum::Corporate, 'sort_order' => 1]);
    Banner::factory()->create(['title' => 'A hero', 'position' => BannerPositionEnum::Hero]);

    $this->getJson('/api/v1/banners?position=card&segment=individual')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'For everyone');

    $this->getJson('/api/v1/banners?position=card&segment=corporate')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'For companies only')
        ->assertJsonPath('data.1.title', 'For everyone');
});
