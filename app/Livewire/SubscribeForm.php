<?php

namespace App\Livewire;

use App\Mail\SubscriberAdminMail;
use App\Mail\SubscriberVerificationMail;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use App\Traits\ValidatesCaptcha;

class SubscribeForm extends Component
{
    use ValidatesCaptcha;

    public $email;

    protected $rules = [
        'email' => 'required|email',
        'captcha' => 'required'
    ];




    public function subscribe()
    {
        $this->validate();

        if (\App\Models\Subscriber::where('email', $this->email)->exists()) {
            session()->flash('message', 'This email is already subscribed.');
            return;
        }

        $token = \Illuminate\Support\Str::random(64);

        $subscriber = \App\Models\Subscriber::create([
            'email' => $this->email,
            'status' => 'pending',
            'verification_token' => $token,
        ]);

        Mail::to($subscriber->email)
            ->send(new \App\Mail\SubscriberVerificationMail($subscriber));



        $settings = app(\App\Settings\SiteSettings::class);

        $emails = array_map('trim', explode(',', $settings->subscriber_recipients));

        Mail::to($emails)
            ->send(new SubscriberAdminMail($subscriber));

        session()->flash('message', 'Check your email to confirm subscription.');

        $this->reset('email');
    }
    public function render()
    {
        return view('livewire.subscribe-form');
    }
}
