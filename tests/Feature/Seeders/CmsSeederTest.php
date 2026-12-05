<?php

use App\Models\Banner;
use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\SeoMeta;
use App\Repositories\GeneralSettingRepository;
use Database\Seeders\CmsSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
});

it('seeds placeholder content for every page the website reads, and can run twice', function (): void {
    $this->seed(CmsSeeder::class);
    $this->seed(CmsSeeder::class);

    expect(Page::query()->pluck('slug')->sort()->values()->all())->toBe([
        'about', 'account-agreement', 'corporate-open-account', 'corporate-services', 'individual-open-account',
        'individual-services', 'install-app', 'privacy', 'security', 'terms',
    ]);
    expect(Page::query()->get())->each(fn ($page) => $page->content->toContain('Placeholder'));
    expect(Faq::query()->count())->toBe(8)
        ->and(Faq::query()->distinct()->pluck('category')->count())->toBe(4)
        ->and(Banner::query()->count())->toBe(7)
        ->and(Banner::query()->whereNotNull('media_id')->count())->toBe(7)
        ->and(Storage::disk('public')->allFiles('media/banner'))->toHaveCount(7)
        ->and(SeoMeta::query()->pluck('page_key')->sort()->values()->all())->toBe(['about', 'contact', 'corporate', 'faq', 'home', 'individual']);
    expect(GeneralSettingRepository::config()['fraud_notice'])->toContain('never ask for your password');
});

it('never mentions UBS in the seeded content', function (): void {
    $this->seed(CmsSeeder::class);

    $text = Page::query()->pluck('content')->implode(' ')
        .Faq::query()->pluck('question')->implode(' ')
        .Banner::query()->pluck('title')->implode(' ')
        .json_encode(GeneralSettingRepository::config());

    expect(mb_strtolower($text))->not->toContain('ubs');
});

it('keeps general settings an admin already filled in', function (): void {
    GeneralSettingRepository::update(['contact_email' => 'real@example.com']);

    $this->seed(CmsSeeder::class);

    expect(GeneralSettingRepository::config())
        ->contact_email->toBe('real@example.com')
        ->contact_phone->not->toBeNull();
});

it('seeds the starting menus only while there are none', function (): void {
    $this->seed(DatabaseSeeder::class);
    $count = MenuItem::query()->count();

    expect($count)->toBe(39)
        ->and(MenuItem::query()->where('location', 'individual_help')->whereNull('icon')->exists())->toBeFalse();

    $this->seed(DatabaseSeeder::class);
    expect(MenuItem::query()->count())->toBe($count);
});
