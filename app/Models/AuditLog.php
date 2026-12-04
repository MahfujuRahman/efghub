<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Permanent record of an admin, customer or system action (SPEC §13.H, MOU §7).
 * Written only through AuditLogRepository::record() / recordUser(); never updated
 * or deleted (the model refuses, and database triggers refuse as well).
 */
#[Fillable([
    'admin_id',
    'user_id',
    'actor_type',
    'action',
    'method',
    'route_name',
    'path',
    'subject_type',
    'subject_id',
    'reason',
    'before',
    'after',
    'meta',
    'ip_address',
    'user_agent',
])]
#[Guarded(['id'])]
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
            'meta' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Audit log entries are permanent and cannot be changed.');
        });

        static::deleting(function (): never {
            throw new LogicException('Audit log entries are permanent and cannot be deleted.');
        });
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
