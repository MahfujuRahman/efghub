<?php

namespace App\Services\Admin\Cms;

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Models\Banner;
use App\Repositories\BannerRepository;
use App\Repositories\GeneralSettingRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Admin → Website → Home page: every home page section of one segment, in page order.
 */
class HomePageService
{
    /**
     * @return array{segment: string, segments: array<string, string>, banners: array<string, Collection<int, Banner>>, texts: array<string, mixed>}
     */
    public function viewData(?string $segment): array
    {
        $segment = in_array($segment, [BannerSegmentEnum::Individual->value, BannerSegmentEnum::Corporate->value], true)
            ? $segment
            : BannerSegmentEnum::Individual->value;

        $banners = [];

        foreach (BannerPositionEnum::cases() as $position) {
            $banners[$position->value] = BannerRepository::adminList($position->value, $segment);
        }

        return [
            'segment' => $segment,
            'segments' => [
                BannerSegmentEnum::Individual->value => __('Individual'),
                BannerSegmentEnum::Corporate->value => __('Corporate'),
            ],
            'banners' => $banners,
            'texts' => GeneralSettingRepository::config(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data): void
    {
        GeneralSettingRepository::updateHome($data);
    }
}
