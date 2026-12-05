@php($siteName = \App\Repositories\BrandingSettingRepository::config()['site_name'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteName }}</title>
</head>
{{-- Inline styles only: many mail apps drop <style> blocks. --}}
<body style="margin:0; padding:0; background-color:#f4f3f0; font-family:Arial, Helvetica, sans-serif;">
    <div style="max-width:520px; margin:0 auto; padding:40px 20px;">
        <p style="margin:0 0 24px; font-size:20px; font-weight:700; color:#0f2a44;">{{ $siteName }}</p>

        <div style="background-color:#ffffff; border:1px solid #e3e1dc; padding:32px;">
            @yield('body')
        </div>

        <p style="margin:24px 0 0; font-size:12px; line-height:1.6; color:#8a8f98;">
            We will never ask for your password or a one-time code by phone, email or chat.
        </p>
    </div>
</body>
</html>
