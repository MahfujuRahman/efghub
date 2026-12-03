<?php

namespace App\Services\Admin\Cms;

use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Enums\StatusEnum;
use App\Repositories\BannerRepository;
use App\Repositories\MediaRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BannerService
{
    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function store(Request $request): array
    {
        $media = $request->hasFile('image') ? MediaRepository::storeByRequest($request->file('image'), 'media/banner') : null;

        $banner = BannerRepository::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'media_id' => $media?->id,
            'link_url' => $request->link_url,
            'position' => $request->position ?? BannerPositionEnum::Hero->value,
            'segment' => $request->segment ?? BannerSegmentEnum::Both->value,
            'sort_order' => $request->sort_order ?? 0,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'status' => $request->status ?? StatusEnum::Active->value,
        ]);

        return ['type' => 'created', 'flashType' => 'success', 'message' => __('Banner created successfully'), 'route' => route('admin.banner.index'), 'data' => $banner, 'delay' => 1000];
    }

    public function find(int $id): Model
    {
        return BannerRepository::findWithMedia($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request, int $id): array
    {
        $banner = BannerRepository::findOrFail($id);
        $media = $request->hasFile('image') ? MediaRepository::storeByRequest($request->file('image'), 'media/banner') : null;

        $banner = BannerRepository::update($banner, [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'media_id' => $media?->id ?? $banner->media_id,
            'link_url' => $request->link_url,
            'position' => $request->position ?? $banner->position,
            'segment' => $request->segment ?? $banner->segment,
            'sort_order' => $request->sort_order ?? $banner->sort_order,
            'starts_at' => $request->starts_at,
            'ends_at' => $request->ends_at,
            'status' => $request->status ?? $banner->status,
        ]);

        return ['type' => 'updated', 'flashType' => 'success', 'message' => __('Banner updated successfully'), 'route' => route('admin.banner.index'), 'data' => $banner, 'delay' => 1000];
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function changeStatus(int $id): array
    {
        $banner = BannerRepository::findOrFail($id);

        BannerRepository::update($banner, [
            'status' => $banner->status === StatusEnum::Active ? StatusEnum::Inactive : StatusEnum::Active,
        ]);

        return ['type' => 'change', 'flashType' => 'success', 'message' => __('Banner status changed successfully'), 'route' => '', 'data' => null, 'delay' => 1000];
    }

    public function destroy(int $id): void
    {
        BannerRepository::findOrFail($id)->delete();
    }
}
