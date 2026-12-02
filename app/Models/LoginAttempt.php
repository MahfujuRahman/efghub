<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One sign-in try by an admin or a customer, whoever made it.
 * Written only through LoginAttemptRepository.
 */
#[Fillable(['guard', 'email', 'admin_id', 'user_id', 'outcome', 'ip_address', 'user_agent'])]
#[Guarded(['id'])]
class LoginAttempt extends Model
{
    public const UPDATED_AT = null;

    public const GUARD_ADMIN = 'admin';

    public const GUARD_WEB = 'web';

    public const SUCCESS = 'success';

    public const WRONG_PASSWORD = 'wrong_password';

    public const WRONG_CODE = 'wrong_code';

    public const LOCKED = 'locked';

    public const INACTIVE = 'inactive';

    /** Outcome => label shown on admin screens. */
    public const OUTCOMES = [
        self::SUCCESS => 'Signed in',
        self::WRONG_PASSWORD => 'Wrong email or password',
        self::WRONG_CODE => 'Wrong two-factor code',
        self::LOCKED => 'Locked out',
        self::INACTIVE => 'Inactive account',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class)->withTrashed();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
