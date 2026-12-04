<?php

namespace App\Services\Admin\Cms;

use App\Enums\MenuLocationEnum;
use App\Enums\StatusEnum;
use App\Models\MenuItem;
use App\Repositories\MenuItemRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MenuItemService
{
    /**
     * Every location in website order, each with its links (all statuses).
     *
     * @return array<int, array{location: MenuLocationEnum, items: Collection<int, MenuItem>}>
     */
    public function sections(): array
    {
        $items = MenuItemRepository::adminList()->groupBy(fn ($item) => $item->location->value);

        return array_map(fn (MenuLocationEnum $location): array => [
            'location' => $location,
            'items' => $items->get($location->value, collect()),
        ], MenuLocationEnum::cases());
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function store(Request $request): array
    {
        $item = MenuItemRepository::create($this->attributes($request));

        return ['type' => 'created', 'flashType' => 'success', 'message' => __('Link added successfully'), 'route' => $this->listRoute($item), 'data' => $item, 'delay' => 1000];
    }

    public function find(int $id): Model
    {
        return MenuItemRepository::findOrFail($id);
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function update(Request $request, int $id): array
    {
        $item = MenuItemRepository::update(MenuItemRepository::findOrFail($id), $this->attributes($request));

        return ['type' => 'updated', 'flashType' => 'success', 'message' => __('Link updated successfully'), 'route' => $this->listRoute($item), 'data' => $item, 'delay' => 1000];
    }

    /**
     * @return array{type: string, flashType: string, message: string, route: string, data: mixed, delay: int}
     */
    public function changeStatus(int $id): array
    {
        $item = MenuItemRepository::findOrFail($id);

        MenuItemRepository::update($item, [
            'status' => $item->status === StatusEnum::Active ? StatusEnum::Inactive : StatusEnum::Active,
        ]);

        return ['type' => 'change', 'flashType' => 'success', 'message' => __('Link status changed successfully'), 'route' => '', 'data' => null, 'delay' => 1000];
    }

    public function destroy(int $id): void
    {
        MenuItemRepository::findOrFail($id)->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Request $request): array
    {
        $location = MenuLocationEnum::from($request->location);

        return [
            'location' => $location,
            'label' => $request->label,
            'url' => trim((string) $request->url),
            'icon' => $location->hasIcon() ? ($request->icon ?: 'document') : null,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? StatusEnum::Active->value,
        ];
    }

    /** Back to the Menus screen, scrolled to the link's location. */
    private function listRoute(Model $item): string
    {
        return route('admin.menu-item.index').'#'.$item->location->value;
    }
}
