{{-- Field error line. Always rendered (empty when valid) so the .axios_form handler can fill it. --}}
@props(['id', 'for', 'messages' => []])

<p
    id="{{ $id }}"
    data-error-for="{{ $for }}"
    role="alert"
    {{ $attributes->class(['mt-1.5 text-sm text-danger', 'hidden' => empty($messages)]) }}
>{{ is_array($messages) ? ($messages[0] ?? '') : $messages }}</p>
