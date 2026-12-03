<x-action
    :can-edit="auth('admin')->user()->can('banner.update')"
    :can-update="auth('admin')->user()->can('banner.update')"
    :can-delete="auth('admin')->user()->can('banner.destroy')"
    :edit-route="route('admin.banner.edit', $banner->id)"
    :status-update-route="route('admin.banner.status.update', $banner->id)"
    :delete-route="route('admin.banner.delete', $banner->id)"
    :status="$banner->status === \App\Enums\StatusEnum::Active"
/>
