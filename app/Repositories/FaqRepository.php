<?php

namespace App\Repositories;

use App\Enums\StatusEnum;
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

    public static function countWithStatus(StatusEnum $status): int
    {
        return self::query()->where('status', $status->value)->count();
    }

    /**
     * @return Collection<int, Faq>
     */
    public static function search(string $term, int $limit): Collection
    {
        return self::query()->where('question', 'like', "%{$term}%")->limit($limit)->get(['id', 'question', 'category']);
    }
}
