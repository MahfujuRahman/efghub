<x-action
    :can-edit="auth('admin')->user()->can('seo-meta.update')"
    :can-delete="auth('admin')->user()->can('seo-meta.destroy')"
    :edit-route="route('admin.seo-meta.edit', $seoMeta->id)"
    :delete-route="route('admin.seo-meta.delete', $seoMeta->id)"
/>
