<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\HomePageUpdateRequest;
use App\Services\Admin\Cms\HomePageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * One screen for the whole website home page: its banners and section texts, in page order.
 */
class HomePageController extends Controller
{
    public function __construct(private readonly HomePageService $homePageService) {}

    public function index(Request $request): View
    {
        return view('admin.cms.home-page.index', array_merge(
            ['title' => 'Home Page'],
            $this->homePageService->viewData($request->query('segment')),
        ));
    }

    public function update(HomePageUpdateRequest $request): JsonResponse
    {
        $this->homePageService->update($request->validated());

        return $this->responseReturn(
            type: 'saved',
            flashType: 'success',
            res: 'Home page texts saved successfully.',
            route: '',
            data: null,
            delay: 800
        );
    }
}
