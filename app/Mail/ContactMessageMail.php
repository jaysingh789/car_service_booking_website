<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;
        public $senderType;
    public $receiverType;
    public $senderName;
    public $messageContent;
    public $actionUrl;

    public $jobId;

    

    /**
     * Create a new message instance.
     */
    public function __construct($senderType, $receiverType, $senderName, $messageContent, $actionUrl, $jobId)
    {
        $this->senderType = $senderType;
        $this->receiverType = $receiverType;
        $this->senderName = $senderName;
        $this->messageContent = $messageContent;
        $this->actionUrl = $actionUrl;
        $this->jobId = $jobId;

        

        
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New message from {$this->senderName} ({$this->senderType})",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contactMessage',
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
