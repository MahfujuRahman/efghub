<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * A soft-deleted page keeps its row, but its slug must come free so a
 * new one can use the address. The old slug is kept inside the new value
 * (my-page → my-page--deleted-12) so the history stays readable.
 */
trait ReleasesSlugOnDelete
{
    public static function bootReleasesSlugOnDelete(): void
    {
        static::deleting(function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
                return;
            }

            if ($model->slug && ! str_contains($model->slug, '--deleted-')) {
                $model->newQuery()->whereKey($model->getKey())->toBase()->update(['slug' => mb_substr($model->slug, 0, 200).'--deleted-'.$model->getKey()]);
            }
        });
    }
}
