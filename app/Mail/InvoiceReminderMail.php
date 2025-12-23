<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceReminderMail extends Mailable
{
    use Queueable, SerializesModels;
      public $parentName;
    public $invoiceNumber;
    public $amount;
    public $dueDate;
    public $paymentLink;
    public $status;
    public $reminderType;
    public $jobId;


    /**
     * Create a new message instance.
     */
     public function __construct($parentName, $invoiceNumber, $amount, $dueDate, $paymentLink, $status = 'pending', $reminderType = 'first', $jobId = null)
    {
        $this->parentName = $parentName;
        $this->invoiceNumber = $invoiceNumber;
        $this->amount = $amount;
        $this->dueDate = $dueDate;
        $this->paymentLink = $paymentLink;
        $this->status = $status;
        $this->reminderType = $reminderType;
        $this->jobId = $jobId;
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {

         $subject = match ($this->reminderType) {
            'first' => "Reminder: Invoice #{$this->invoiceNumber} Due Soon (Job ID {$this->jobId})",
            'second' => "Final Reminder: Invoice #{$this->invoiceNumber} Overdue (Job ID {$this->jobId})",
            default => "Invoice Reminder: #{$this->invoiceNumber} (Job ID {$this->jobId})",
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoiceReminder',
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
