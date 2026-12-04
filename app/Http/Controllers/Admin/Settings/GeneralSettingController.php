<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\GeneralSettingUpdateRequest;
use App\Services\Admin\Settings\GeneralSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * Public contact and company details shown on the website (header, footer, contact page).
 */
class GeneralSettingController extends Controller
{
    public function __construct(private readonly GeneralSettingService $generalSettingService) {}

    public function index(): View
    {
        return view('admin.settings.general.index', array_merge(
            ['title' => 'General Settings'],
            $this->generalSettingService->viewData(),
        ));
    }

    public function update(GeneralSettingUpdateRequest $request): JsonResponse
    {
        $this->generalSettingService->update($request->validated());

        return $this->responseReturn(
            type: 'saved',
            flashType: 'success',
            res: 'General settings saved successfully.',
            route: route('admin.general-setting.index'),
            data: null,
            delay: 800
        );
    }
}
