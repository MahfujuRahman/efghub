<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Enums\MenuLocationEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\MenuItemRequest;
use App\Models\MenuItem;
use App\Services\Admin\Cms\MenuItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

/**
 * Website menus: header menus, "How can we help?" tiles and footer links, grouped by where they appear.
 */
class MenuItemController extends Controller
{
    public function __construct(private readonly MenuItemService $menuItemService) {}

    public function index(): View
    {
        return view('admin.cms.menu-item.index', [
            'title' => 'Menus',
            'sections' => $this->menuItemService->sections(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cms.menu-item.create', [
            'title' => 'Add Link',
            'locations' => MenuLocationEnum::options(),
            'icons' => MenuItem::ICONS,
        ]);
    }

    public function store(MenuItemRequest $request): JsonResponse
    {
        $result = $this->menuItemService->store($request);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function edit(int $id): View
    {
        return view('admin.cms.menu-item.edit', [
            'title' => 'Edit Link',
            'item' => $this->menuItemService->find($id),
            'locations' => MenuLocationEnum::options(),
            'icons' => MenuItem::ICONS,
        ]);
    }

    public function update(MenuItemRequest $request, int $id): JsonResponse
    {
        $result = $this->menuItemService->update($request, $id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function statusUpdate(int $id): JsonResponse
    {
        $result = $this->menuItemService->changeStatus($id);

        return $this->responseReturn(type: $result['type'], flashType: $result['flashType'], res: $result['message'], route: $result['route'], data: $result['data'], delay: $result['delay']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->menuItemService->destroy($id);

        return $this->responseReturn(type: 'deleted', flashType: 'success', res: 'Link deleted successfully', route: '', data: null, delay: 800);
    }
}
