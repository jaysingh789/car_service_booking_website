<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RoleEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $url,$name,$email,$password,$user_exist;
    /**
     * Create a new message instance.
     */
    public function __construct( $url, $email, $password, $name,$user_exist)
    {
        $this->url = $url;
        $this->email = $email;
        $this->password = $password;
        $this->name = $name;
        $this->user_exist = $user_exist;

    }
  

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You have invited to join as a group',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // $path = emailTemplate('change_email');
        return new Content(
            view: 'emails.role',
            with: [
                'url' => $this->url,
                'email' => $this->email,
                'password' => $this->password,
                'name' => $this->name,
                'user_exist' => $this->user_exist
            ],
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
