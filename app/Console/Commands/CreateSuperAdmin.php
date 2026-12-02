<?php

namespace App\Console\Commands;

use App\Enums\StatusEnum;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use App\Repositories\AuditLogRepository;
use App\Services\Admin\RolePermissionSyncService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * The only way the first admin account is made (SPEC §15: no hidden or seeded
 * admin accounts). Runs once: when a Super Administrator already exists, further
 * staff accounts are created inside the admin portal by an authorised admin.
 */
#[Signature('admin:create-super-admin {--name= : Full name} {--email= : Email address}')]
#[Description('Create the first Super Administrator account of the admin portal')]
class CreateSuperAdmin extends Command
{
    public function handle(RolePermissionSyncService $sync): int
    {
        $sync->sync();

        if (AdminRepository::superAdminExists()) {
            $this->components->error('A Super Administrator already exists. Create further admin accounts in the admin portal.');

            return self::FAILURE;
        }

        $data = [
            'name' => $this->option('name') ?: $this->ask('Full name'),
            'email' => $this->option('email') ?: $this->ask('Email address'),
            'password' => $this->secret('Password (at least 12 characters, upper and lower case, a number and a symbol)'),
            'password_confirmation' => $this->secret('Repeat the password'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:admins,email'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->components->error($message);
            }

            return self::FAILURE;
        }

        $admin = DB::transaction(function () use ($data): Admin {
            /** @var Admin $admin */
            $admin = AdminRepository::create([
                'name' => $data['name'],
                'email' => strtolower(trim((string) $data['email'])),
                'password' => $data['password'],
                'password_changed_at' => now(),
                'status' => StatusEnum::Active,
            ]);

            $admin->assignRole(Admin::SUPER_ADMIN_ROLE);

            AuditLogRepository::record(
                action: 'admin.super_admin_created',
                subject: $admin,
                after: ['name' => $admin->name, 'email' => $admin->email, 'role' => Admin::SUPER_ADMIN_ROLE],
                reason: 'First Super Administrator created with php artisan admin:create-super-admin',
            );

            return $admin;
        });

        $this->components->info("Super Administrator {$admin->email} created. Sign in at /admin/login.");

        return self::SUCCESS;
    }
}
