<?php

it('serves the spa shell with the mount point and csrf meta on the home page', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('id="app"', false)
        ->assertSee('<meta name="csrf-token"', false);
});

it('serves the spa shell for deep client-side paths', function (): void {
    $this->get('/individual/services/anything')
        ->assertOk()
        ->assertSee('id="app"', false);
});

it('serves the spa shell for every public website page', function (string $path): void {
    $this->get($path)
        ->assertOk()
        ->assertSee('id="app"', false);
})->with([
    '/individual',
    '/corporate',
    '/individual/services',
    '/corporate/services',
    '/individual/open-account',
    '/corporate/open-account',
    '/about',
    '/contact',
    '/faq',
    '/security',
    '/privacy',
    '/terms',
    '/install',
    '/apply',
    '/login',
]);

it('does not serve the spa shell for unknown api paths', function (): void {
    $this->getJson('/api/v1/does-not-exist')
        ->assertNotFound()
        ->assertDontSee('id="app"', false);
});

it('does not serve the spa shell under the admin path', function (): void {
    $this->get('/admin/spa-shell-check')
        ->assertDontSee('id="app"', false);
});
