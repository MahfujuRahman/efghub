<?php

namespace App\Http\Controllers\Admin\Cms;

use App\DataTables\Admin\BannerDataTable;
use App\Enums\BannerPositionEnum;
use App\Enums\BannerSegmentEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\BannerRequest;
use App\Services\Admin\Cms\BannerService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BannerController extends Controller
{
    public function __construct(private readonly BannerService $bannerService) {}

    public function index(BannerDataTable $dataTable): JsonResponse|View|Response
    {
        return $dataTable->render('admin.cms.banner.index', [
            'title' => 'Banners',
            'positions' => BannerPositionEnum::options(),
            'segments' => BannerSegmentEnum::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cms.banner.create', [
            'title' => 'Create Banner',
            'positions' => BannerPositionEnum::options(),
            'segments' => BannerSegmentEnum::options(),
        ]);
    }

    public function store(BannerRequest $request): JsonResponse
    {
        $result = $this->bannerService->store($request);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function edit(int $id): View
    {
        $banner = $this->bannerService->find($id);

        return view('admin.cms.banner.edit', [
            'title' => 'Edit Banner',
            'banner' => $banner,
            'positions' => BannerPositionEnum::options(),
            'segments' => BannerSegmentEnum::options(),
        ]);
    }

    public function update(BannerRequest $request, int $id): JsonResponse
    {
        $result = $this->bannerService->update($request, $id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function statusUpdate(int $id): JsonResponse
    {
        $result = $this->bannerService->changeStatus($id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->bannerService->destroy($id);

        return $this->responseReturn(type: 'deleted', flashType: 'success', res: 'Banner deleted successfully', route: route('admin.banner.index'), data: null, delay: 800);
    }
}
