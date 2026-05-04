<?php

namespace App\Livewire;

use App\Mail\ContactAdminMail;
use App\Models\ContactEnquiry;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;
use App\Traits\ValidatesCaptcha;

class ContactForm extends Component
{
    use ValidatesCaptcha;

    public $name = '';
    public $email = '';
    public $phone = '';
    public $message = '';
    public $successMessage = '';


    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'message' => 'required|string|max:1000',
        'captcha' => 'required' // manual trigger
    ];

    public function submit()
    {
        $this->validate();


        $enquiry = ContactEnquiry::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
        ]);


        $settings = app(\App\Settings\SiteSettings::class);
        $emails = array_map('trim', explode(',', $settings->contact_form_recipients));

        Mail::to($emails)->send(new ContactAdminMail($enquiry));


        $this->successMessage = 'Your enquiry has been submitted successfully. Our team will get back to you shortly.';


        $this->reset(['name', 'email', 'phone', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
