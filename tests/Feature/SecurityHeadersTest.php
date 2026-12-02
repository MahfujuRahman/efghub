<?php

it('sends the baseline security headers on every response', function (string $path): void {
    $this->get($path)
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy');
})->with([
    'spa' => ['/'],
    'admin sign-in' => [fn (): string => route('admin.login')],
]);

it('tells search engines not to index the admin portal', function (): void {
    $this->get(route('admin.login'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

it('sends HSTS only over HTTPS', function (): void {
    $this->get('/')->assertHeaderMissing('Strict-Transport-Security');
    $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});
