@extends('emails.layout')

@section('body')
    <h1 style="margin:0 0 12px; font-size:20px; font-weight:400; color:#0f2a44;">{{ $heading }}</h1>
    <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#4a5563;">
        {{ $intro }} It expires in {{ $expiresInMinutes }} minutes.
    </p>

    <div style="background-color:#f4f3f0; padding:20px; text-align:center; margin-bottom:24px;">
        <span style="font-size:32px; font-weight:700; letter-spacing:8px; color:#0f2a44;">{{ $code }}</span>
    </div>

    <p style="margin:0; font-size:13px; line-height:1.6; color:#8a8f98;">{{ $footnote }}</p>
@endsection
