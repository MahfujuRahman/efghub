<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'account_application_id', 'user_id', 'agreement_version', 'agreement_hash', 'agreement_text', 'signer_name',
    'signature_media_id', 'pdf_media_id', 'consent_text', 'signed_at', 'ip_address', 'user_agent',
])]
#[Guarded(['id'])]
class ApplicationSignature extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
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
    public function signatureMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'signature_media_id');
    }

    /**
     * @return BelongsTo<Media, $this>
     */
    public function pdfMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'pdf_media_id');
    }
}
