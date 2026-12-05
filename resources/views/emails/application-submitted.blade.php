@extends('emails.layout')

@section('body')
    <h1 style="margin:0 0 12px; font-size:20px; font-weight:400; color:#0f2a44;">Thank you, {{ $customerName }}</h1>
    <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#4a5563;">
        We have received your {{ strtolower($accountType) }} application. Our team checks every application and its documents by hand; this usually takes 2–3 business days.
    </p>
    <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#4a5563;">
        Your reference: <strong style="color:#0f2a44;">{{ $reference }}</strong>
    </p>
    <p style="margin:0; font-size:14px; line-height:1.6; color:#4a5563;">
        We will email you when there is news. You can also log in at any time to see the status of your application and download your signed agreement.
    </p>
@endsection
