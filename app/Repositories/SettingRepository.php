<?php

namespace App\Repositories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Generic key-value settings store. A settings screen (branding, general
 * contact details, and any future one) reads/writes through this rather than
 * the Setting model directly, so caching stays centralized and consistent.
 */
class SettingRepository extends Repository
{
    public static function model(): string
    {
        return Setting::class;
    }

    /**
     * @return array<string, mixed>
     */
    public static function group(string $group): array
    {
        return Cache::rememberForever(
            self::cacheKey($group),
            fn (): array => self::query()->where('group', $group)->get()->mapWithKeys(
                fn (Model $setting): array => [$setting->key => self::cast($setting)]
            )->all()
        );
    }

    public static function get(string $group, string $key, mixed $default = null): mixed
    {
        return self::group($group)[$key] ?? $default;
    }

    /**
     * @param  array<string, array{value: mixed, type?: string, is_public?: bool}>  $values
     */
    public static function setMany(string $group, array $values): void
    {
        foreach ($values as $key => $config) {
            self::query()->updateOrCreate(
                ['group' => $group, 'key' => $key],
                [
                    'value' => is_bool($config['value']) ? ($config['value'] ? '1' : '0') : $config['value'],
                    'type' => $config['type'] ?? 'string',
                    'is_public' => $config['is_public'] ?? false,
                ]
            );
        }

        Cache::forget(self::cacheKey($group));
    }

    private static function cast(Model $setting): mixed
    {
        return match ($setting->type) {
            'boolean' => (bool) (int) $setting->value,
            'integer' => (int) $setting->value,
            default => $setting->value,
        };
    }

    private static function cacheKey(string $group): string
    {
        return "settings.{$group}";
    }
}
