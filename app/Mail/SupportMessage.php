<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SupportMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        string $subject,
        public string $body,
    ) {
        $this->subject = $subject;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            to: ['support@pigmentor.app'],
            subject: $this->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.support-message',
        );
    }
}
