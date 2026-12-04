<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    @php($branding = \App\Repositories\BrandingSettingRepository::config())
    @if ($branding['favicon']?->url)
        <link rel="icon" href="{{ $branding['favicon']->url }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    {{-- Saved theme and sidebar state, applied before first paint (no inline script, CSP-ready). --}}
    <script src="{{ asset('assets/admin/js/admin-theme.js') }}"></script>
    <title>@hasSection('title')@yield('title') · @endif{{ $branding['site_name'] }} {{ __('Admin') }}</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="h-full bg-section font-sans text-body antialiased">
    {{-- Flash messages are shown as toasts by resources/js/admin/helpers/core.js (no inline scripts). --}}
    @foreach (['success', 'error', 'warning', 'info'] as $flashType)
        @if (session()->has($flashType))
            <div hidden data-flash="{{ $flashType }}">{{ session($flashType) }}</div>
        @endif
    @endforeach

    @include('admin.layout.includes.sidebar')

    <div id="admin-main" class="flex min-h-full flex-col lg:pl-64">
        @include('admin.layout.includes.header')

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>

    @include('admin.layout.partials.scripts')
</body>
</html>
