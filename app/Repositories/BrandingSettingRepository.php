<?php

namespace App\Repositories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;

/**
 * Admin-editable branding: site name, logo and browser favicon, used by the
 * admin layout and served to the website through MetaController::branding().
 *
 * Values live in the `settings` table, the images themselves go through
 * MediaRepository so they inherit the app's normal storage handling.
 */
class BrandingSettingRepository
{
    private const GROUP = 'branding';

    /**
     * @return array{site_name: string, logo: ?Media, favicon: ?Media}
     */
    public static function config(): array
    {
        // The admin layout reads this on every single page load, including
        // before `migrate` has run on a fresh install.
        if (! Schema::hasTable('settings')) {
            return ['site_name' => (string) config('app.name'), 'logo' => null, 'favicon' => null];
        }

        return [
            'site_name' => SettingRepository::get(self::GROUP, 'site_name') ?: (string) config('app.name'),
            'logo' => self::media('logo_media_id'),
            'favicon' => self::media('favicon_media_id'),
        ];
    }

    private static function media(string $key): ?Model
    {
        $id = SettingRepository::get(self::GROUP, $key);

        return $id ? MediaRepository::find((int) $id) : null;
    }

    /**
     * Only replaces an image when a new file is actually uploaded — saving
     * the form without touching the file inputs must not wipe the existing
     * logo/favicon.
     *
     * @param  array{site_name?: ?string}  $data
     */
    public static function update(
        array $data,
        ?UploadedFile $logo = null,
        ?UploadedFile $favicon = null,
    ): void {
        $values = [
            'site_name' => ['value' => $data['site_name'] ?? null, 'is_public' => true],
        ];

        if ($logo) {
            $values['logo_media_id'] = ['value' => MediaRepository::storeByRequest($logo, 'media/branding')->id, 'is_public' => true];
        }

        if ($favicon) {
            $values['favicon_media_id'] = ['value' => MediaRepository::storeByRequest($favicon, 'media/branding')->id, 'is_public' => true];
        }

        SettingRepository::setMany(self::GROUP, $values);
    }

    /**
     * Clears one image back to the built-in default.
     */
    public static function removeImage(string $which): void
    {
        $key = match ($which) {
            'favicon' => 'favicon_media_id',
            default => 'logo_media_id',
        };

        SettingRepository::setMany(self::GROUP, [$key => ['value' => null, 'is_public' => true]]);
    }
}
