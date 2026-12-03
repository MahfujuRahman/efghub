<x-action
    :can-edit="auth('admin')->user()->can('faq.update')"
    :can-update="auth('admin')->user()->can('faq.update')"
    :can-delete="auth('admin')->user()->can('faq.destroy')"
    :edit-route="route('admin.faq.edit', $faq->id)"
    :status-update-route="route('admin.faq.status.update', $faq->id)"
    :delete-route="route('admin.faq.delete', $faq->id)"
    :status="$faq->status === \App\Enums\StatusEnum::Active"
/>
