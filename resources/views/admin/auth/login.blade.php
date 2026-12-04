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
    @endif
    <title>{{ $branding['site_name'] }} | Admin Access</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-full flex-col bg-page font-sans text-body antialiased">
{{--
    Admin sign-in, corporate bank style: slim header, compact form, security notice beside it,
    legal footer. No marketing copy, no credentials shown, no inline scripts or styles
    (password eye, Caps Lock warning and submit: resources/js/admin/helpers/core.js).
--}}

{{-- Header --}}
<header class="border-b border-line">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
        <div class="flex items-center gap-3">
            @if ($branding['logo']?->url)
                <img src="{{ $branding['logo']->url }}" alt="" class="h-9 w-auto max-w-40 object-contain">
            @else
                <span class="h-6 w-1 bg-accent" aria-hidden="true"></span>
            @endif
            <span class="text-lg font-semibold tracking-tight text-heading">{{ $branding['site_name'] }}</span>
            <span class="hidden h-5 w-px bg-line-strong sm:block" aria-hidden="true"></span>
            <span class="hidden text-sm text-muted sm:block">{{ __('Administration') }}</span>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs text-muted">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            {{ __('Secure connection') }}
        </span>
    </div>
</header>

{{-- Main --}}
<main class="flex-1">
    <div class="mx-auto grid max-w-6xl gap-12 px-6 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16">

        {{-- Sign-in form --}}
        <section class="lg:col-span-6 xl:col-span-5">
            <h1 class="text-3xl font-light tracking-tight text-heading sm:text-4xl">{{ __('Staff sign in') }}</h1>
            <p class="mt-3 text-sm text-muted">{{ __('Sign in with your staff email address and password.') }}</p>

            <form action="{{ route('admin.authenticate') }}" method="POST" class="axios_form mt-10 space-y-6" novalidate>
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-heading">{{ __('Email address') }}</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        autocapitalize="off"
                        spellcheck="false"
                        required
                        autofocus
                        aria-describedby="error-email"
                        class="block w-full rounded-none border border-line-strong bg-field px-3.5 py-3 text-sm text-heading transition-colors focus:border-heading focus:outline-none focus:ring-1 focus:ring-heading"
                    >
                    <x-input-error id="error-email" for="email" :messages="$errors->get('email')" />
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-heading">{{ __('Password') }}</label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            autocomplete="current-password"
                            required
                            data-caps-check
                            aria-describedby="error-password caps-warning"
                            class="block w-full rounded-none border border-line-strong bg-field py-3 pl-3.5 pr-12 text-sm text-heading transition-colors focus:border-heading focus:outline-none focus:ring-1 focus:ring-heading"
                        >
                        <button
                            type="button"
                            data-action="toggle-password"
                            data-target="password"
                            aria-controls="password"
                            aria-pressed="false"
                            aria-label="{{ __('Show password') }}"
                            class="absolute inset-y-0 right-0 flex items-center px-3.5 text-muted hover:text-heading"
                        >
                            <svg data-icon-show class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg data-icon-hide class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    <p id="caps-warning" data-caps-warning class="mt-1.5 hidden text-sm text-warning" role="status">{{ __('Caps Lock is on.') }}</p>
                    <x-input-error id="error-password" for="password" :messages="$errors->get('password')" />
                </div>

                <button
                    type="submit"
                    class="inline-flex min-w-40 items-center justify-center gap-2 rounded-none bg-brand px-8 py-3 text-sm font-semibold text-on-accent transition-colors hover:bg-heading/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
                >
                    <svg data-loading-icon class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>{{ __('Sign in') }}</span>
                </button>
            </form>

            <p class="mt-10 border-t border-line pt-6 text-sm text-muted">
                {{ __('Forgotten your password or locked out? Contact your Super Administrator.') }}
            </p>

            {{-- Demo Super Administrator (social-cart-app dev credentials box): APP_ENV=local only. --}}
            @if (app()->isLocal())
                <div class="mt-6 flex items-center justify-between gap-4 border border-dashed border-line-strong bg-section px-5 py-4">
                    <div class="space-y-1 font-mono text-sm">
                        <p class="text-[10px] font-sans font-semibold uppercase tracking-[0.14em] text-faint">{{ __('Demo login (local only)') }}</p>
                        <p><span class="text-muted">{{ __('Email') }}:</span> <span class="select-all text-heading">{{ \Database\Seeders\AdminSeeder::DEMO_EMAIL }}</span></p>
                        <p><span class="text-muted">{{ __('Pass') }}:</span> <span class="select-all text-heading">{{ \Database\Seeders\AdminSeeder::DEMO_PASSWORD }}</span></p>
                    </div>
                    <button
                        type="button"
                        data-action="fill-demo-login"
                        data-email="{{ \Database\Seeders\AdminSeeder::DEMO_EMAIL }}"
                        data-password="{{ \Database\Seeders\AdminSeeder::DEMO_PASSWORD }}"
                        class="shrink-0 border border-line-strong bg-card px-4 py-2 text-sm font-semibold text-heading hover:bg-chip"
                    >{{ __('Autofill') }}</button>
                </div>
            @endif
        </section>

        {{-- Security notice --}}
        <aside class="lg:col-span-5 lg:col-start-8">
            <div class="border-l-2 border-accent bg-section px-6 py-6 sm:px-8">
                <h2 class="text-base font-semibold text-heading">{{ __('Security notice') }}</h2>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-muted">
                    <li class="flex gap-3">
                        <span class="mt-2 h-1 w-1 shrink-0 bg-heading" aria-hidden="true"></span>
                        {{ __('This system is for authorised staff only. All access and every action is recorded.') }}
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-2 h-1 w-1 shrink-0 bg-heading" aria-hidden="true"></span>
                        {{ __('Never share your password. We will never ask for it by email, phone or chat.') }}
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-2 h-1 w-1 shrink-0 bg-heading" aria-hidden="true"></span>
                        {{ __('Check the address bar shows this site and a secure connection before you sign in.') }}
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-2 h-1 w-1 shrink-0 bg-heading" aria-hidden="true"></span>
                        {{ __('Sign out and close the browser when you finish, especially on a shared computer.') }}
                    </li>
                </ul>
            </div>
        </aside>
    </div>
</main>

{{-- Footer --}}
<footer class="border-t border-line">
    <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-6 text-xs text-faint sm:flex-row sm:items-center sm:justify-between">
        <p>&copy; {{ date('Y') }} {{ $branding['site_name'] }}. {{ __('All rights reserved.') }}</p>
        <p>{{ __('Unauthorised access is prohibited and may be prosecuted.') }}</p>
    </div>
</footer>
</body>
</html>
