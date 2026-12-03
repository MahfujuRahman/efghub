<?php

use App\Support\PublicPages;

it('lists every public page except the ones marked noindex', function (): void {
    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('application/xml')
        ->and($response->getContent())
        ->toContain('<loc>'.url('/').'</loc>', '<loc>'.url('/about').'</loc>', '<loc>'.url('/corporate/services').'</loc>')
        ->not->toContain(url('/apply').'</loc>');

    expect(substr_count($response->getContent(), '<url>'))->toBe(count(PublicPages::PAGES) - count(PublicPages::NOT_INDEXED));
});
