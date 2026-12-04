<?php

use App\Models\Page;

it('adds the placeholder website content on an empty site', function (): void {
    $this->seed();

    expect(Page::query()->where('slug', 'about')->exists())->toBeTrue();
});

it('never overwrites website content that already exists', function (): void {
    Page::factory()->create(['slug' => 'about', 'title' => 'Our real about page']);

    $this->seed();

    expect(Page::query()->where('slug', 'about')->value('title'))->toBe('Our real about page')
        ->and(Page::query()->count())->toBe(1);
});
