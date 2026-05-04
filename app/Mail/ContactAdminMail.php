<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $settings;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
        $this->settings = app(\App\Settings\SiteSettings::class);
    }

    /**
     * Email subject
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Contact Enquiry Received'
        );
    }

    /**
     * Email content
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-admin',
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
