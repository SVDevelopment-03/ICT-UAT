<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class NewsletterVerifyMail extends Mailable
{
    public $subscriber;

    public function __construct($subscriber)
    {
        $this->subscriber = $subscriber;
    }

    public function build()
    {
        return $this->subject('Verify Your Newsletter Subscription')
            ->view('emails.newsletter-verify');
    }
}
