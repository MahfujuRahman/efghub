<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Database\Factories\AdminFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * A staff account of the admin portal. Signs in through the `admin` guard only.
 */
#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'password_changed_at',
    'status',
    'last_login_at',
    'last_login_ip',
    'created_by',
    'updated_by',
])]
#[Hidden([
    'password',
    'two_factor_secret',
    'two_factor_recovery_codes',
])]
class Admin extends Authenticatable
{
    /** @use HasFactory<AdminFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    public const SUPER_ADMIN_ROLE = 'Super Administrator';

    /** Roles and permissions of the admin portal live on their own guard. */
    protected string $guard_name = 'admin';

    /**
     * Admins never get a "remember me" cookie (admins table has no remember_token
     * column), so sign-out must not try to rotate one.
     */
    protected $rememberTokenName = '';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'password' => 'hashed',
            'password_changed_at' => 'datetime',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(self::SUPER_ADMIN_ROLE);
    }

    public function isActive(): bool
    {
        return $this->status === StatusEnum::Active;
    }

    public function hasTwoFactor(): bool
    {
        return $this->two_factor_confirmed_at !== null && $this->two_factor_secret !== null;
    }
}
