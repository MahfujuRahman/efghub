<x-action
    :can-edit="auth('admin')->user()->can('page.update')"
    :can-update="auth('admin')->user()->can('page.update')"
    :can-delete="auth('admin')->user()->can('page.destroy')"
    :edit-route="route('admin.page.edit', $page->id)"
    :status-update-route="route('admin.page.status.update', $page->id)"
    :delete-route="route('admin.page.delete', $page->id)"
    :status="$page->status === \App\Enums\PageStatusEnum::Published"
/>
