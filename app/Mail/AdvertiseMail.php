<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdvertiseMail extends Mailable
{
    use Queueable, SerializesModels;
    public $subject,$data,$emailText;

    /**
     * Create a new message instance.
     */
    public function __construct($subject ,$emailText, $userData)
    {
        $this->subject = $subject;
        $this->data = $userData;
        $this->emailText = $emailText;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        $path = emailTemplate('advertise_email');
        return new Content(
            view: $path,
            with: [
                'user' => $this->data,
                'emailText'=>$this->emailText
            ]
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
