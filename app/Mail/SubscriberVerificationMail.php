<?php

namespace App\Mail;

use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SubscriberVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subscriber;
    public $verificationUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Subscriber $subscriber)
    {
        $this->subscriber = $subscriber;

        $this->verificationUrl = url('/newsletter/verify/' . $subscriber->verification_token);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirm your newsletter subscription',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-subscriber',
            with: [
                'verificationUrl' => $this->verificationUrl,
                'subscriber' => $this->subscriber
            ],
        );
    }

    /**
     * Get attachments
     */
    public function attachments(): array
    {
        return [];
    }
}
