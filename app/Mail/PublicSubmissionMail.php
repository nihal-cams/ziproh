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
        private readonly ?string $submissionType = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(replyTo: [new Address($this->fields['email'])], subject: "ZIPROH – {$this->heading} – {$this->reference}");
    }

    public function content(): Content
    {
        [$title, $description, $label] = match ($this->submissionType) {
            'contact' => ['New Contact Us enquiry', 'A visitor has submitted the Contact Us form. Their information is provided below.', 'Website enquiry notification'],
            'join-community' => ['New community membership submission', 'A visitor has submitted the Join the ZIPROH Community form. Their information is provided below.', 'Community membership notification'],
            'partner-with-ziproh' => ['New partnership enquiry', 'A visitor has submitted the Partner with ZIPROH form. Their information is provided below.', 'Partnership enquiry notification'],
            'career-application' => ['New career application', 'A candidate has submitted a Career Application. Their information is provided below. Uploaded documents are attached to this email.', 'Career application notification'],
            'become-associate' => ['New associate application', 'A candidate has submitted the Become a ZIPROH Associate form. Their information is provided below. Uploaded documents are attached to this email.', 'Associate application notification'],
            default => [$this->heading, 'A new website submission has been received. The submitted information is provided below.', 'Website submission notification'],
        };

        return new Content(
            view: $this->submissionType === 'contact' ? 'emails.submissions.contact' : 'emails.submissions.notification',
            text: 'emails.submissions.plain',
            with: ['notificationTitle' => $title, 'notificationDescription' => $description, 'notificationLabel' => $label],
        );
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
