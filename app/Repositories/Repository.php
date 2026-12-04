<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Base for every repository (social-cart-app pattern, with the fixes from
 * docs/reference/social-cart-app-audit.md §8.5). Repositories only query and
 * persist; they never build HTTP responses, flash messages or routes.
 */
abstract class Repository
{
    /**
     * @return class-string<Model>
     */
    abstract public static function model(): string;

    /**
     * @return Builder<Model>
     */
    public static function query(): Builder
    {
        return static::model()::query();
    }

    /**
     * @return Collection<int, Model>
     */
    public static function getAll(): Collection
    {
        return static::query()->latest()->get();
    }

    public static function countAll(): int
    {
        return static::query()->count();
    }

    public static function first(): ?Model
    {
        return static::query()->first();
    }

    public static function find(int $primaryKey): ?Model
    {
        return static::query()->find($primaryKey);
    }

    public static function findOrFail(int $primaryKey): Model
    {
        return static::query()->findOrFail($primaryKey);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function create(array $data): Model
    {
        return static::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model->refresh();
    }

    public static function delete(int $primaryKey): bool
    {
        return static::model()::destroy($primaryKey) > 0;
    }
}
