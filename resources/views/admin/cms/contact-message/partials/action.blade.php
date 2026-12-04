<x-action
    :can-view="auth('admin')->user()->can('contact-message.view')"
    :view-route="route('admin.contact-message.show', $contactMessage->id)"
/>
