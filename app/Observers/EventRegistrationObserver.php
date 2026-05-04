<?php

namespace App\Observers;

use App\Models\EventRegistration;
use Illuminate\Support\Facades\Mail;

class EventRegistrationObserver
{
    public function saved(EventRegistration $eventRegistration): void
    {
        // SEND WELCOME MAIL ONLY WHEN FIRST CREATED
        if ($eventRegistration->wasRecentlyCreated) {
            Mail::to($eventRegistration->email)
                ->send(new \App\Mail\EventRegistrationSuccessMail($eventRegistration));
        }

        // SEND CONFIRMATION MAIL ONLY WHEN ADMIN CHANGES STATUS TO CONFIRMED
        if (
            $eventRegistration->wasChanged('status') &&
            $eventRegistration->getOriginal('status') !== 'confirmed' &&
            $eventRegistration->status === 'confirmed'
        ) {
            Mail::to($eventRegistration->email)
                ->send(new \App\Mail\EventRegistrationMail($eventRegistration));
        }
    }
}
