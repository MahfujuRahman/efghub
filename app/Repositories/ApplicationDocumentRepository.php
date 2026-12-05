<?php

namespace App\Repositories;

use App\Models\ApplicationDocument;
use Illuminate\Database\Eloquent\Model;

class ApplicationDocumentRepository extends Repository
{
    public static function model(): string
    {
        return ApplicationDocument::class;
    }

    public static function findForApplication(int $applicationId, int $documentId): ?Model
    {
        return self::query()->where('account_application_id', $applicationId)->with('media')->find($documentId);
    }

    public static function findByType(int $applicationId, string $documentType): ?Model
    {
        return self::query()->where('account_application_id', $applicationId)->where('document_type', $documentType)->with('media')->first();
    }
}
