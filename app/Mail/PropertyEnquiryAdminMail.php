<?php

namespace App\Mail;

use App\Models\PropertyEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PropertyEnquiryAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;

    /**
     * Create a new message instance.
     */
    public function __construct(PropertyEnquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    /**
     * Email subject
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Property Enquiry Received'
        );
    }

    /**
     * Email content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.property-enquiry-admin',
        );
    }

    /**
     * Attachments
     */
    public function attachments(): array
    {
        return [];
    }
}
