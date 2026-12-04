<?php

use App\Models\Admin;
use App\Services\Admin\RolePermissionSyncService;
use Database\Seeders\AdminSeeder;

beforeEach(function (): void {
    app(RolePermissionSyncService::class)->sync();
});

it('creates the demo Super Administrator on the local environment', function (): void {
    $this->app['env'] = 'local';

    $this->seed(AdminSeeder::class);

    $admin = Admin::query()->where('email', AdminSeeder::DEMO_EMAIL)->sole();

    expect($admin->isSuperAdmin())->toBeTrue()
        ->and($admin->isActive())->toBeTrue();
});

it('does not create any account outside the local environment', function (string $environment): void {
    $this->app['env'] = $environment;

    $this->seed(AdminSeeder::class);

    expect(Admin::query()->count())->toBe(0);
})->with(['production', 'staging', 'testing']);

it('does not create the demo account twice', function (): void {
    $this->app['env'] = 'local';

    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    expect(Admin::query()->where('email', AdminSeeder::DEMO_EMAIL)->count())->toBe(1);
});
