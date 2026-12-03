{{-- Status badge (social-cart-app x-status API), only the statuses this project uses, colours from the theme tokens. --}}
@props(['status'])

@php
    $status = $status instanceof \BackedEnum ? $status->value : (string) $status;

    $statusMap = [
        'active' => ['class' => 'bg-success/10 text-success', 'icon' => 'fa-check-circle'],
        'published' => ['class' => 'bg-success/10 text-success', 'icon' => 'fa-globe'],
        'handled' => ['class' => 'bg-success/10 text-success', 'icon' => 'fa-check-double'],
        'draft' => ['class' => 'bg-chip text-muted', 'icon' => 'fa-pen-to-square'],
        'inactive' => ['class' => 'bg-danger/10 text-danger', 'icon' => 'fa-times-circle'],
        'open' => ['class' => 'bg-warning/10 text-warning', 'icon' => 'fa-envelope'],
    ];

    $config = $statusMap[$status] ?? ['class' => 'bg-chip text-muted', 'icon' => 'fa-circle'];
@endphp

<span class="inline-flex items-center justify-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold leading-tight {{ $config['class'] }}">
    <i class="fa {{ $config['icon'] }} text-[10px]" aria-hidden="true"></i>
    <span>{{ str($status)->headline() }}</span>
</span>
