<?php

namespace App\Mail;

use App\Models\ApplicationFormApply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ApplicationFormAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */


    public function __construct(public ApplicationFormApply $applicationFormApply)
    {
        $this->applicationFormApply->education = is_array($applicationFormApply->education) ? $applicationFormApply->education : json_decode($applicationFormApply->education);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
           
        // dd($this->applicationFormApply->email);
        return new Envelope(
            from: new Address(config('mail.from.address')),
            to: [
                new Address(config('mail.from.address'))
            ],
            subject: 'New Application Submission Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.application-form-admin-template'
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
