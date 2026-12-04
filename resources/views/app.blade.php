<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="application-name" content="{{ $siteName }}">

    <title>{{ $metaTitle }}</title>
    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    @if ($canonicalUrl)
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif
    @if ($noIndex)
        <meta name="robots" content="noindex">
    @endif

    {{-- Installable website (PWA) --}}
    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#0b2545">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="icon" href="{{ $favicon ?? asset('icons/favicon-32.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-page text-body antialiased">
    <div id="app"></div>

    <noscript>
        <p>{{ $siteName }} needs JavaScript. Please enable JavaScript in your browser and reload the page.</p>
    </noscript>
</body>
</html>
