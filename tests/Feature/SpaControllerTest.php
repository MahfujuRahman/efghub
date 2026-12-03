<?php

use App\Models\SeoMeta;

it('writes the CMS SEO title, description and canonical into the page shell', function (): void {
    SeoMeta::factory()->create([
        'page_key' => 'about',
        'meta_title' => 'About our company',
        'meta_description' => 'Who we are and what we do.',
        'canonical_url' => null,
    ]);

    $this->get('/about')
        ->assertOk()
        ->assertSee('<title>About our company</title>', false)
        ->assertSee('<meta name="description" content="Who we are and what we do.">', false)
        ->assertSee('<link rel="canonical" href="'.url('/about').'">', false)
        ->assertDontSee('name="robots"', false);
});

it('falls back to the site name when a page has no SEO meta', function (): void {
    $this->get('/faq')
        ->assertOk()
        ->assertSee('<title>'.e(config('app.name')).'</title>', false)
        ->assertDontSee('name="description"', false);
});

it('escapes SEO values written by admins', function (): void {
    SeoMeta::factory()->create([
        'page_key' => 'home',
        'meta_title' => '</title><script>alert(1)</script>',
        'meta_description' => '"><script>alert(2)</script>',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertDontSee('<script>alert(2)</script>', false);
});

it('marks unknown paths and entry pages as noindex', function (string $path): void {
    $this->get($path)->assertOk()->assertSee('<meta name="robots" content="noindex">', false);
})->with(['/apply', '/not-a-page']);

it('links the web app manifest and the app icons', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="manifest" href="'.route('manifest').'">', false)
        ->assertSee('icons/apple-touch-icon.png', false);
});
