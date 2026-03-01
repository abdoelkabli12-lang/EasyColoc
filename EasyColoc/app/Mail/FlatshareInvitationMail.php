<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FlatshareInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $inviterName,
        public string $flatshareName,
        public string $inviteLink,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation to join {$this->flatshareName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.flatshare-invitation',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
