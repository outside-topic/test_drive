<?php

namespace App\Mail;

use App\Models\CommonBrochureRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RequestBrochureMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $country = null;
    public function __construct(public CommonBrochureRequest $commonbrochurerequest, $country)
    {
        $this->country = $country;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        
        return new Envelope(
            subject: 'Common Brochure Request Received'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.brochure-request-template',
            with: [
                'name' => $this->commonbrochurerequest->name,
                'email' => $this->commonbrochurerequest->email,
                'contact' => $this->commonbrochurerequest->contact,
                'country' => $this->country
            ]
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
