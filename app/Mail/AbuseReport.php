<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** One report from the Report Abuse page, as plain text. Replies go to the person who sent it. */
class AbuseReport extends Mailable
{
    /** @param array<string, string> $lines label => answer */
    public function __construct(public string $type, public array $lines, public string $reporter) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Abuse report: ' . $this->type, replyTo: [new Address($this->reporter)]);
    }

    public function content(): Content
    {
        return new Content(text: 'emails.abuse-report');
    }
}
