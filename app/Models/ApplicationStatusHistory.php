<?php

namespace App\Models;

use App\Enums\ApplicationStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['account_application_id', 'from_status', 'to_status', 'actor_type', 'actor_id', 'note'])]
#[Guarded(['id'])]
class ApplicationStatusHistory extends Model
{
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => ApplicationStatusEnum::class,
            'to_status' => ApplicationStatusEnum::class,
        ];
    }
}
