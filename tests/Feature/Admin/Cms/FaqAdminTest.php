<?php

use App\Enums\FaqCategoryEnum;
use App\Enums\StatusEnum;
use App\Models\AuditLog;
use App\Models\Faq;

/**
 * Admin → Website → FAQ: list, create, edit, activate/deactivate and delete, each behind its permission and audited.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.faq.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the faq permission', function (): void {
    $faq = Faq::factory()->create();
    $this->actingAs(adminWithPermissions(['page.view']), 'admin');

    $this->get(route('admin.faq.index'))->assertForbidden();
    $this->postJson(route('admin.faq.status.update', $faq->id))->assertForbidden();
});

it('lists FAQs and filters them by category', function (): void {
    Faq::factory()->create(['question' => 'Corporate question?', 'category' => FaqCategoryEnum::Corporate]);
    Faq::factory()->create(['question' => 'Deposit question?', 'category' => FaqCategoryEnum::Deposits]);
    $this->actingAs(adminWithPermissions(['faq.view']), 'admin');

    $this->get(route('admin.faq.index'))->assertOk()->assertSee('faq-table');

    $this->getJson(route('admin.faq.index', ['draw' => 1, 'category' => 'deposits']), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.question', 'Deposit question?')
        ->assertJsonPath('data.0.category', 'Deposits');
});

it('opens the create and edit forms', function (): void {
    $faq = Faq::factory()->create(['question' => 'How do I deposit?']);
    $this->actingAs(adminWithPermissions(['faq.create', 'faq.update']), 'admin');

    $this->get(route('admin.faq.create'))->assertOk()->assertSee('Create FAQ');
    $this->get(route('admin.faq.edit', $faq->id))->assertOk()->assertSee('How do I deposit?');
});

it('creates an FAQ with a cleaned answer and records it in the audit log', function (): void {
    $this->actingAs(adminWithPermissions(['faq.create']), 'admin')
        ->postJson(route('admin.faq.store'), [
            'question' => 'Is my money safe?',
            'answer' => '<p>Yes<script>alert(1)</script></p><img src="x" onerror="alert(1)">',
            'category' => 'security',
            'sort_order' => 3,
            'status' => 'active',
        ])
        ->assertOk()
        ->assertJsonPath('status', true);

    $faq = Faq::query()->sole();
    expect($faq->category)->toBe(FaqCategoryEnum::Security)
        ->and($faq->sort_order)->toBe(3)
        ->and($faq->answer)->toContain('Yes')->not->toContain('<script')->not->toContain('onerror');
    expect(AuditLog::query()->where('route_name', 'admin.faq.store')->exists())->toBeTrue();
});

it('validates the FAQ form', function (): void {
    $this->actingAs(adminWithPermissions(['faq.create']), 'admin')
        ->postJson(route('admin.faq.store'), ['question' => '', 'answer' => '', 'category' => 'loans', 'status' => 'maybe', 'sort_order' => -1])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['question', 'answer', 'category', 'status', 'sort_order']);
});

it('updates an FAQ', function (): void {
    $faq = Faq::factory()->create(['category' => FaqCategoryEnum::Individual]);

    $this->actingAs(adminWithPermissions(['faq.update']), 'admin')
        ->postJson(route('admin.faq.update', $faq->id), ['question' => 'Changed?', 'answer' => '<p>Changed</p>', 'category' => 'corporate', 'sort_order' => 9, 'status' => 'inactive'])
        ->assertOk();

    expect($faq->refresh())
        ->question->toBe('Changed?')
        ->category->toBe(FaqCategoryEnum::Corporate)
        ->status->toBe(StatusEnum::Inactive);
    expect(AuditLog::query()->where('route_name', 'admin.faq.update')->exists())->toBeTrue();
});

it('toggles the status through a POST only', function (): void {
    $faq = Faq::factory()->create();
    $this->actingAs(adminWithPermissions(['faq.update']), 'admin');

    $this->get(route('admin.faq.status.update', $faq->id))->assertMethodNotAllowed();
    $this->postJson(route('admin.faq.status.update', $faq->id))->assertOk()->assertJsonPath('status', true);

    expect($faq->refresh()->status)->toBe(StatusEnum::Inactive);
    expect(AuditLog::query()->where('route_name', 'admin.faq.status.update')->exists())->toBeTrue();
});

it('deletes an FAQ', function (): void {
    $faq = Faq::factory()->create();

    $this->actingAs(adminWithPermissions(['faq.destroy']), 'admin')
        ->deleteJson(route('admin.faq.delete', $faq->id))
        ->assertOk();

    $this->assertSoftDeleted('faqs', ['id' => $faq->id]);
    expect(AuditLog::query()->where('route_name', 'admin.faq.delete')->exists())->toBeTrue();
});

it('sorts the list by the column the admin clicks', function (): void {
    Faq::factory()->create(['question' => 'B question?', 'sort_order' => 1]);
    Faq::factory()->create(['question' => 'A question?', 'sort_order' => 2]);
    $this->actingAs(adminWithPermissions(['faq.view']), 'admin');

    $query = [
        'draw' => 1,
        'columns' => [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => 'false', 'searchable' => 'false'],
            ['data' => 'question', 'name' => 'question', 'orderable' => 'true', 'searchable' => 'true'],
        ],
        'order' => [['column' => 1, 'dir' => 'asc']],
    ];

    $this->getJson(route('admin.faq.index', $query), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertJsonPath('data.0.question', 'A question?')
        ->assertJsonPath('data.1.question', 'B question?');
});
