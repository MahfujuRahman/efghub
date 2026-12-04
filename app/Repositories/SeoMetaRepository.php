<?php

namespace App\Repositories;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Model;

/**
 * SEO title, description and canonical for each public route of the website,
 * keyed by page_key (home, individual, corporate, about, contact, faq, …).
 */
class SeoMetaRepository extends Repository
{
    public static function model(): string
    {
        return SeoMeta::class;
    }

    public static function findByPageKey(string $pageKey): ?Model
    {
        return self::query()->where('page_key', $pageKey)->first();
    }
}
