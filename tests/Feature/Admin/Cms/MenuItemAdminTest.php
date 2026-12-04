<?php

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use App\Models\AuditLog;
use App\Models\MenuItem;

/**
 * Admin → Website → Menus: header menus, help tiles and footer links, grouped by where they appear.
 */
it('sends a guest to the admin sign-in page', function (): void {
    $this->get(route('admin.menu-item.index'))->assertRedirect(route('admin.login'));
});

it('refuses an admin without the menu permission', function (): void {
    $this->actingAs(adminWithPermissions(['banner.view']), 'admin')
        ->get(route('admin.menu-item.index'))
        ->assertForbidden();
});

it('lists every location with its links, including switched-off ones', function (): void {
    MenuItem::factory()->create(['location' => MenuLocationEnum::CorporateHelp, 'label' => 'Trade finance', 'icon' => 'building']);
    MenuItem::factory()->inactive()->create(['location' => MenuLocationEnum::FooterLegal, 'label' => 'Cookie policy', 'url' => '/cookies']);
    $this->actingAs(adminWithPermissions(['menu-item.view', 'menu-item.create']), 'admin');

    $this->get(route('admin.menu-item.index'))
        ->assertOk()
        ->assertSeeInOrder([MenuLocationEnum::IndividualMain->label(), MenuLocationEnum::CorporateHelp->label(), 'Trade finance', MenuLocationEnum::FooterLegal->label(), 'Cookie policy'])
        ->assertSee(route('admin.menu-item.create', ['location' => 'footer_company']));
});

it('opens the create form with the location preselected, and the edit form', function (): void {
    $item = MenuItem::factory()->create(['label' => 'Edit me']);
    $this->actingAs(adminWithPermissions(['menu-item.create', 'menu-item.update']), 'admin');

    $this->get(route('admin.menu-item.create', ['location' => 'corporate_help']))
        ->assertOk()
        ->assertSee('<option value="corporate_help" selected', false);
    $this->get(route('admin.menu-item.edit', $item->id))->assertOk()->assertSee('Edit me');
});

it('adds a link, keeps the icon only for help tiles and records it in the audit log', function (): void {
    $this->actingAs(adminWithPermissions(['menu-item.create']), 'admin');

    $this->postJson(route('admin.menu-item.store'), [
        'location' => 'individual_help', 'label' => 'Cards', 'url' => '/individual/services', 'icon' => 'card', 'sort_order' => 5, 'status' => 'active',
    ])->assertOk()->assertJsonPath('redirect_to', route('admin.menu-item.index').'#individual_help');

    $this->postJson(route('admin.menu-item.store'), [
        'location' => 'footer_company', 'label' => 'Careers', 'url' => 'https://example.com/jobs', 'icon' => 'card', 'status' => 'active',
    ])->assertOk();

    expect(MenuItem::query()->where('label', 'Cards')->sole()->icon)->toBe('card')
        ->and(MenuItem::query()->where('label', 'Careers')->sole()->icon)->toBeNull();
    expect(AuditLog::query()->where('route_name', 'admin.menu-item.store')->exists())->toBeTrue();
});

it('refuses links a browser could run or that leave the site by a trick', function (string $url): void {
    $this->actingAs(adminWithPermissions(['menu-item.create']), 'admin')
        ->postJson(route('admin.menu-item.store'), ['location' => 'footer_help', 'label' => 'Bad', 'url' => $url, 'status' => 'active'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['url']);
})->with(['javascript:alert(1)', '//evil.example', '/\\evil.example', 'faq', 'data:text/html,hi']);

it('updates, switches off and deletes a link', function (): void {
    $item = MenuItem::factory()->create(['location' => MenuLocationEnum::FooterHelp, 'label' => 'Old']);
    $this->actingAs(adminWithPermissions(['menu-item.update', 'menu-item.destroy']), 'admin');

    $this->postJson(route('admin.menu-item.update', $item->id), ['location' => 'footer_help', 'label' => 'New', 'url' => '/contact', 'status' => 'active'])->assertOk();
    expect($item->refresh()->label)->toBe('New');

    $this->postJson(route('admin.menu-item.status.update', $item->id))->assertOk();
    expect($item->refresh()->status)->toBe(StatusEnum::Inactive);

    $this->deleteJson(route('admin.menu-item.delete', $item->id))->assertOk();
    expect(MenuItem::query()->count())->toBe(0);
});
