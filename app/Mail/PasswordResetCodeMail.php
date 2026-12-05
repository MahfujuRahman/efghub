<?php

namespace App\Mail;

use App\Repositories\BrandingSettingRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Forgot password: the code that lets the customer choose a new password.
 */
class PasswordResetCodeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $code,
        public readonly int $expiresInMinutes,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reset your password – '.BrandingSettingRepository::config()['site_name']);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code', with: [
            'heading' => 'Reset your password',
            'intro' => 'Use this code to choose a new password.',
            'footnote' => 'If you did not ask to reset your password, ignore this email — your password stays the same. We will never ask you for this code by phone.',
        ]);
    }
}
