<?php

namespace App\Repositories;

use App\Enums\ApplicationStatusEnum;
use App\Models\AccountApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AccountApplicationRepository extends Repository
{
    public static function model(): string
    {
        return AccountApplication::class;
    }

    /**
     * The customer's latest application, with its files and signature.
     */
    public static function latestFor(User $user): ?Model
    {
        return self::query()->where('user_id', $user->id)->with(['documents.media', 'signature'])->latest('id')->first();
    }

    /**
     * One of the customer's own applications; another customer's id is "not found".
     */
    public static function findOwned(User $user, int $id): ?Model
    {
        return self::query()->where('user_id', $user->id)->with(['documents.media', 'signature'])->find($id);
    }

    public static function hasOpenApplication(User $user): bool
    {
        return self::query()->where('user_id', $user->id)
            ->whereNotIn('status', [ApplicationStatusEnum::Approved->value, ApplicationStatusEnum::Declined->value])
            ->exists();
    }

    /**
     * Changes the status and writes the history row: the only way a status changes.
     */
    public static function moveTo(Model $application, ApplicationStatusEnum $status, string $actorType, ?int $actorId, ?string $note = null, array $extra = []): Model
    {
        $from = $application->status;

        $application->update(['status' => $status, ...$extra]);
        $application->statusHistories()->create([
            'from_status' => $from,
            'to_status' => $status,
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'note' => $note,
        ]);

        return $application;
    }
}
