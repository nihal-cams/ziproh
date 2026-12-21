<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PublicSubmissionMail extends Mailable
{
    public function __construct(
        public readonly string $heading,
        public readonly string $reference,
        public readonly array $fields,
        private readonly array $documents,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(replyTo: [new Address($this->fields['email'])], subject: "ZIPROH – {$this->heading} – {$this->reference}");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.submissions.notification', text: 'emails.submissions.plain');
    }

    public function attachments(): array
    {
        $attachments = [];
        foreach ($this->documents as $i => $document) {
            $name = $i === 0 ? 'CV' : 'Supporting-document-'.$i;
            $attachments[] = Attachment::fromPath($document->getRealPath())
                ->as($name.'.'.strtolower($document->getClientOriginalExtension()))->withMime($document->getMimeType());
        }

        return $attachments;
    }
}
