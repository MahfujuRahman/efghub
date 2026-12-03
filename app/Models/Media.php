<?php

namespace App\Models;

use App\Enums\MediaTypeEnum;
use Database\Factories\MediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable(['storage', 'src', 'path', 'extension', 'size', 'type', 'original_file', 'variants'])]
#[Guarded(['id'])]
class Media extends Model
{
    /** @use HasFactory<MediaFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MediaTypeEnum::class,
            'variants' => 'array',
        ];
    }

    /**
     * Absolute public URL of the file (MediaRepository stores on the `public` disk),
     * or null when the file is missing, so a client falls back to its own default.
     *
     * @return Attribute<?string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->src && Storage::disk('public')->exists($this->src)) {
                return asset(Storage::disk('public')->url($this->src));
            }

            return null;
        });
    }
}
