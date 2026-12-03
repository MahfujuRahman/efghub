<?php

namespace App\Repositories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Collection;

class FaqRepository extends Repository
{
    public static function model(): string
    {
        return Faq::class;
    }

    /**
     * Active FAQs in display order, optionally for one category.
     *
     * @return Collection<int, Faq>
     */
    public static function activeList(?string $category = null): Collection
    {
        return self::query()->active()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('sort_order')
            ->get();
    }
}
