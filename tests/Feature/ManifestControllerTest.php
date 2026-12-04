<?php

it('returns an installable web app manifest named after the branding', function (): void {
    $response = $this->get('/manifest.webmanifest')->assertOk();

    expect($response->headers->get('Content-Type'))->toBe('application/manifest+json');

    $response->assertJson([
        'name' => config('app.name'),
        'start_url' => '/',
        'display' => 'standalone',
    ]);

    expect(collect($response->json('icons'))->pluck('sizes')->all())->toContain('192x192', '512x512');
});
