<?php

namespace App\Repositories;

use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BannerRepository extends Repository
{
    public static function model(): string
    {
        return Banner::class;
    }

    public static function findWithMedia(int $id): Model
    {
        return self::query()->with('media')->findOrFail($id);
    }

    /**
     * Live banners (active and inside their dates) in display order. A segment gets its
     * own banners and the ones shown to both segments.
     *
     * @return Collection<int, Banner>
     */
    public static function liveList(?string $position = null, ?string $segment = null): Collection
    {
        return self::query()->live()
            ->when($position, fn ($query) => $query->where('position', $position))
            ->when($segment, fn ($query) => $query->whereIn('segment', [$segment, BannerSegmentEnum::Both->value]))
            ->with('media')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Every banner of one position a segment shows (its own and the shared ones), whatever its
     * status or dates, in display order — for the admin Home page screen.
     *
     * @return Collection<int, Banner>
     */
    public static function adminList(string $position, string $segment): Collection
    {
        return self::query()
            ->where('position', $position)
            ->whereIn('segment', [$segment, BannerSegmentEnum::Both->value])
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public static function countWithStatus(StatusEnum $status): int
    {
        return self::query()->where('status', $status->value)->count();
    }

    /**
     * @return Collection<int, Banner>
     */
    public static function search(string $term, int $limit): Collection
    {
        return self::query()->where('title', 'like', "%{$term}%")->limit($limit)->get(['id', 'title', 'position']);
    }
}
