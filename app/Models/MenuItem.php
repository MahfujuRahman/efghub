<?php

namespace App\Models;

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use Database\Factories\MenuItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['location', 'label', 'url', 'icon', 'sort_order', 'status'])]
#[Guarded(['id'])]
class MenuItem extends Model
{
    /** @use HasFactory<MenuItemFactory> */
    use HasFactory;

    /** Icons the website can draw for a help tile (resources/js/components/site/SiteIcon.vue). */
    public const ICONS = ['user', 'building', 'card', 'document', 'shield', 'question', 'envelope', 'phone', 'lock', 'clock'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'location' => MenuLocationEnum::class,
            'status' => StatusEnum::class,
        ];
    }
}
