<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\BrandingUpdateRequest;
use App\Services\Admin\Settings\BrandingSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class BrandingController extends Controller
{
    public function __construct(private readonly BrandingSettingService $brandingSettingService) {}

    public function index(): View
    {
        return view('admin.settings.branding.index', array_merge(
            ['title' => 'Branding'],
            $this->brandingSettingService->viewData(),
        ));
    }

    public function update(BrandingUpdateRequest $request): JsonResponse
    {
        return $this->respond($this->brandingSettingService->update($request));
    }

    public function removeLogo(): JsonResponse
    {
        return $this->respond($this->brandingSettingService->removeImage('logo'));
    }

    public function removeFavicon(): JsonResponse
    {
        return $this->respond($this->brandingSettingService->removeImage('favicon'));
    }

    /**
     * @param  array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}  $result
     */
    private function respond(array $result): JsonResponse
    {
        return $this->responseReturn(
            type: $result['type'],
            flashType: $result['flashType'],
            res: $result['message'],
            route: $result['route'],
            data: $result['data'],
            delay: $result['delay'],
        );
    }
}
