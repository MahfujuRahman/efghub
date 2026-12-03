<?php

use App\Support\SafeHtml;

/**
 * Admin-written page HTML keeps its formatting but loses anything that could run in a visitor's browser.
 */
it('keeps ordinary formatting', function (): void {
    $html = '<h2>Your data</h2><p>We keep <strong>only</strong> what we <em>need</em>. <a href="https://example.com/help">Help</a></p><ul><li>One</li></ul>';

    expect(SafeHtml::clean($html))->toBe($html);
});

it('removes scripts, event handlers and dangerous links', function (): void {
    $clean = SafeHtml::clean(
        '<p onclick="steal()">Hi<script>alert(1)</script></p>'
        .'<img src="x" onerror="alert(1)">'
        .'<a href="javascript:alert(1)">bad</a>'
        .'<a href="java&#09;script:alert(1)">tabbed</a>'
        .'<a href="data:text/html,<script>alert(1)</script>">data</a>'
        .'<iframe src="https://evil.example"></iframe>'
        .'<svg onload="alert(1)"></svg>'
        .'<style>body{display:none}</style>'
        .'<p style="position:fixed">styled</p>'
    );

    foreach (['<script', 'onclick', 'onerror', 'onload', 'javascript:', 'data:', '<iframe', '<svg', '<style', 'style='] as $bad) {
        expect($clean)->not->toContain($bad);
    }
    expect($clean)->toContain('Hi')->toContain('>bad</a>')->toContain('styled');
});

it('turns Quill bullet lists back into ul lists', function (): void {
    expect(SafeHtml::clean('<ol><li data-list="bullet"><span class="ql-ui"></span>One</li></ol>'))->toBe('<ul><li>One</li></ul>');
});

it('returns an empty string for empty input', function (): void {
    expect(SafeHtml::clean(null))->toBe('')->and(SafeHtml::clean('   '))->toBe('');
});
