<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TutorShortlistMail extends Mailable
{
    use Queueable, SerializesModels;
        public $tutorRequests;
    public $viewMoreUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($tutorRequests, $viewMoreUrl)
    {
         $this->tutorRequests = $tutorRequests;
        $this->viewMoreUrl = $viewMoreUrl;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Shortlisted Tutors Are Here!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.tutorShortlist',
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
