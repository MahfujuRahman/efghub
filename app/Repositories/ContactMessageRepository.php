<?php

namespace App\Repositories;

use App\Models\ContactMessage;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ContactMessageRepository extends Repository
{
    public static function model(): string
    {
        return ContactMessage::class;
    }

    public static function findWithHandler(int $id): Model
    {
        return self::query()->with('handler')->findOrFail($id);
    }

    public static function markHandled(Model $contactMessage, int $adminId): void
    {
        if ($contactMessage->handled_at !== null) {
            return;
        }

        $contactMessage->update([
            'handled_at' => now(),
            'handled_by' => $adminId,
        ]);
    }

    public static function countUnhandled(): int
    {
        return self::query()->whereNull('handled_at')->count();
    }

    public static function countSince(CarbonInterface $since): int
    {
        return self::query()->where('created_at', '>=', $since)->count();
    }

    /**
     * Messages received per calendar day since the given moment, keyed by `Y-m-d`.
     *
     * @return Collection<string, int>
     */
    public static function dailyCountsSince(CarbonInterface $since): Collection
    {
        return self::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');
    }

    /**
     * @return Collection<int, Model>
     */
    public static function latest(int $limit): Collection
    {
        return self::query()->latest()->limit($limit)->get();
    }

    /**
     * @return Collection<int, Model>
     */
    public static function search(string $term, int $limit): Collection
    {
        return self::query()
            ->where(fn ($query) => $query->where('subject', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"))
            ->latest()
            ->limit($limit)
            ->get(['id', 'name', 'subject', 'email']);
    }
}
