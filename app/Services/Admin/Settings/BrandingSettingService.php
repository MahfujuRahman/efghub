<?php

namespace App\Services\Admin\Settings;

use App\Repositories\BrandingSettingRepository;
use Illuminate\Http\Request;

class BrandingSettingService
{
    /**
     * @return array<string, mixed>
     */
    public function viewData(): array
    {
        return ['branding' => BrandingSettingRepository::config()];
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request): array
    {
        BrandingSettingRepository::update(
            ['site_name' => $request->input('site_name')],
            $request->file('logo'),
            $request->file('favicon'),
        );

        return [
            'type' => 'saved',
            'flashType' => 'success',
            'message' => 'Branding updated successfully.',
            'route' => route('admin.branding.index'),
            'data' => null,
            'delay' => 800,
        ];
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function removeImage(string $which): array
    {
        BrandingSettingRepository::removeImage($which);

        return [
            'type' => 'deleted',
            'flashType' => 'success',
            'message' => ucfirst($which).' reset to default.',
            'route' => route('admin.branding.index'),
            'data' => null,
            'delay' => 800,
        ];
    }
}
