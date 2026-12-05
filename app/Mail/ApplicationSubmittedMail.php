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
 * Sent when a customer signs and submits their account application.
 */
class ApplicationSubmittedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $customerName,
        public readonly string $reference,
        public readonly string $accountType,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'We have received your application '.$this->reference.' – '.BrandingSettingRepository::config()['site_name']);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.application-submitted');
    }
}
