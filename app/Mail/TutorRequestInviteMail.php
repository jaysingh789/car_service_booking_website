<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\TutorRequest;


class TutorRequestInviteMail extends Mailable
{
    use Queueable, SerializesModels;
  public $tutorRequest;
    public $tutorApplyUrl;
    /**
     * Create a new message instance.
     */
    public function __construct(TutorRequest $tutorRequest, $tutorApplyUrl)
    {
         $this->tutorRequest = $tutorRequest;
        $this->tutorApplyUrl = $tutorApplyUrl; // Link tutor will click to apply
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Tutor Request Invitation',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.tutorRequestInvite',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
