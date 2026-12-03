<?php

namespace App\Repositories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Model;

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
}
