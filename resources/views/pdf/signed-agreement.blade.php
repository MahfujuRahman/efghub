<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $agreementTitle }} — {{ $application->reference }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2933; line-height: 1.5; }
        h1 { font-size: 18px; font-weight: normal; margin: 0 0 4px; color: #0f2a44; }
        h2 { font-size: 13px; margin: 18px 0 6px; color: #0f2a44; }
        .muted { color: #6b7280; }
        .agreement { border-top: 1px solid #d1d5db; border-bottom: 1px solid #d1d5db; padding: 8px 0; margin: 12px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 6px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        td.label { width: 32%; color: #6b7280; }
        .signature { height: 70px; border-bottom: 1px solid #9ca3af; margin-top: 6px; }
    </style>
</head>
<body>
    <p class="muted">{{ $siteName }}</p>
    <h1>{{ $agreementTitle }}</h1>
    <p class="muted">Application {{ $application->reference }} · {{ $application->type->label() }}</p>

    <div class="agreement">{!! \App\Support\SafeHtml::clean($signature->agreement_text) !!}</div>

    <h2>Consent</h2>
    <p>{{ $signature->consent_text }}</p>

    <h2>Signature</h2>
    <img class="signature" src="{{ $signatureImage }}" alt="Signature">
    <p>{{ $signature->signer_name }}@if ($company = $application->section('company')), on behalf of {{ $company['company_name'] ?? '' }}@endif</p>

    <h2>Signature record</h2>
    <table>
        <tr><td class="label">Customer number</td><td>{{ $user->customer_number }}</td></tr>
        <tr><td class="label">Customer email</td><td>{{ $user->email }}</td></tr>
        <tr><td class="label">Application reference</td><td>{{ $application->reference }}</td></tr>
        @if ($company = $application->section('company'))
            <tr><td class="label">Company</td><td>{{ $company['company_name'] ?? '' }}</td></tr>
            <tr><td class="label">Registration number</td><td>{{ $company['registration_number'] ?? '' }}</td></tr>
        @endif
        <tr><td class="label">Agreement version</td><td>{{ $signature->agreement_version }}</td></tr>
        <tr><td class="label">Agreement SHA-256</td><td style="font-family: DejaVu Sans Mono, monospace; font-size: 9px;">{{ $signature->agreement_hash }}</td></tr>
        <tr><td class="label">Signed at (UTC)</td><td>{{ $signature->signed_at->utc()->format('Y-m-d H:i:s') }}</td></tr>
        <tr><td class="label">IP address</td><td>{{ $signature->ip_address }}</td></tr>
        <tr><td class="label">Device</td><td>{{ $signature->user_agent }}</td></tr>
    </table>
</body>
</html>
