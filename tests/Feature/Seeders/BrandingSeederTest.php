<?php

use App\Models\Media;
use App\Repositories\BrandingSettingRepository;
use Database\Seeders\BrandingSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
});

it('sets the placeholder logo and favicon once, keeping the site name', function (): void {
    BrandingSettingRepository::update(['site_name' => 'Example Finance']);

    $this->seed(BrandingSeeder::class);
    $this->seed(BrandingSeeder::class);

    $branding = BrandingSettingRepository::config();
    expect($branding['site_name'])->toBe('Example Finance')
        ->and($branding['logo'])->not->toBeNull()
        ->and($branding['favicon'])->not->toBeNull()
        ->and(Media::query()->count())->toBe(2);
    Storage::disk('public')->assertExists($branding['logo']->src);
});

it('never replaces a logo the admin uploaded', function (): void {
    BrandingSettingRepository::update(['site_name' => 'Example Finance'], UploadedFile::fake()->image('own-logo.png', 200, 60));
    $ownLogoId = BrandingSettingRepository::config()['logo']->id;

    $this->seed(BrandingSeeder::class);

    expect(BrandingSettingRepository::config()['logo']->id)->toBe($ownLogoId)
        ->and(BrandingSettingRepository::config()['favicon'])->not->toBeNull();
});
