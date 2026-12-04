<?php

it('blocks the admin, API and sign-in paths and points to the sitemap', function (): void {
    $response = $this->get('/robots.txt')->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('text/plain')
        ->and($response->getContent())
        ->toContain('Disallow: /admin', 'Disallow: /admin-login', 'Disallow: /api/', 'Sitemap: '.route('sitemap.index'));
});
