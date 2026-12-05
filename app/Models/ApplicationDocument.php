<?php

namespace App\Models;

use App\Enums\ApplicationDocumentTypeEnum;
use App\Enums\DocumentStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['account_application_id', 'media_id', 'document_type', 'status', 'rejection_reason'])]
#[Guarded(['id'])]
class ApplicationDocument extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'document_type' => ApplicationDocumentTypeEnum::class,
            'status' => DocumentStatusEnum::class,
        ];
    }

    /**
     * @return BelongsTo<AccountApplication, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(AccountApplication::class, 'account_application_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}
