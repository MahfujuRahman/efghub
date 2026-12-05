<?php

namespace App\Models;

use App\Enums\AccountTypeEnum;
use App\Enums\ApplicationStatusEnum;
use Database\Factories\AccountApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'reference', 'type', 'status', 'current_step', 'data', 'submitted_at'])]
#[Guarded(['id'])]
#[Hidden(['data'])]
class AccountApplication extends Model
{
    /** @use HasFactory<AccountApplicationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AccountTypeEnum::class,
            'status' => ApplicationStatusEnum::class,
            'data' => 'encrypted:array',
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<ApplicationDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    /**
     * @return HasOne<ApplicationSignature, $this>
     */
    public function signature(): HasOne
    {
        return $this->hasOne(ApplicationSignature::class);
    }

    /**
     * @return HasMany<ApplicationStatusHistory, $this>
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public function isDraft(): bool
    {
        return $this->status === ApplicationStatusEnum::Draft;
    }

    /**
     * The saved answers of one step.
     *
     * @return array<string, mixed>
     */
    public function section(string $step): array
    {
        return (array) ($this->data[$step] ?? []);
    }
}
