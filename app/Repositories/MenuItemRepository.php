<?php

namespace App\Repositories;

use App\Enums\StatusEnum;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Collection;

class MenuItemRepository extends Repository
{
    public static function model(): string
    {
        return MenuItem::class;
    }

    /**
     * Active links of every location, in display order.
     *
     * @return Collection<int, MenuItem>
     */
    public static function activeList(): Collection
    {
        return self::query()
            ->where('status', StatusEnum::Active->value)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'location', 'label', 'url', 'icon']);
    }

    /**
     * Every link, whatever its status, in display order — for the admin Menus screen.
     *
     * @return Collection<int, MenuItem>
     */
    public static function adminList(): Collection
    {
        return self::query()->orderBy('sort_order')->orderBy('id')->get();
    }
}
