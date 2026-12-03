<?php

namespace App\Services\Admin\Settings;

use App\Repositories\GeneralSettingRepository;

class GeneralSettingService
{
    /**
     * @return array<string, mixed>
     */
    public function viewData(): array
    {
        return ['general' => GeneralSettingRepository::config()];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data): void
    {
        GeneralSettingRepository::update($data);
    }
}
