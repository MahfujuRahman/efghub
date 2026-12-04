<?php

namespace App\Repositories;

use App\Enums\PageStatusEnum;
use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PageRepository extends Repository
{
    public static function model(): string
    {
        return Page::class;
    }

    public static function findPublishedBySlug(string $slug): ?Model
    {
        return self::query()->where('slug', $slug)->where('status', PageStatusEnum::Published->value)->first();
    }

    /**
     * @param  list<string>  $slugs
     * @return Collection<string, Model>
     */
    public static function findBySlugs(array $slugs): Collection
    {
        return self::query()->whereIn('slug', $slugs)->get(['id', 'title', 'slug', 'status'])->keyBy('slug');
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return self::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists();
    }

    public static function countWithStatus(PageStatusEnum $status): int
    {
        return self::query()->where('status', $status->value)->count();
    }

    /**
     * @return Collection<int, Model>
     */
    public static function search(string $term, int $limit): Collection
    {
        return self::query()
            ->where(fn ($query) => $query->where('title', 'like', "%{$term}%")->orWhere('slug', 'like', "%{$term}%"))
            ->limit($limit)
            ->get(['id', 'title', 'slug']);
    }
}
