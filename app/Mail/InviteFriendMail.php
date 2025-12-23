<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InviteFriendMail extends Mailable
{
    use Queueable, SerializesModels;
    public $invite,$link;

    /**
     * Create a new message instance.
     */
    public function __construct($invite,$link)
    {
        $this->invite = $invite;
        $this->link = $link;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invitation til at blive medlem af ".generalSetting('websiteName'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        $path = emailTemplate('invite_friend');
        return new Content(
            view: $path,
            with: [
                'name' => $this->invite->friend_name,
                'link' => $this->link,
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
