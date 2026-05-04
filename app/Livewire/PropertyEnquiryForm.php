<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PropertyEnquiry;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropertyEnquiryAdminMail;
use App\Mail\PropertyEnquiryCustomerMail;
use App\Traits\ValidatesCaptcha;


class PropertyEnquiryForm extends Component
{
    use ValidatesCaptcha;

    public $propertyId;


    public $requester_name = '';
    public $email = '';
    public $phone = '';
    public $enquiry_type = '';
    public $subject = '';
    public $description = '';

    protected $rules = [
        'requester_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'enquiry_type' => 'required|string',
        'subject' => 'required|string|max:255',
        'description' => 'required|string|max:1000',
        'captcha' => 'required'
    ];

    public function mount($propertyId)
    {
        $this->propertyId = $propertyId;
    }

    public function submit()
    {
        $this->validate();

        $enquiry = PropertyEnquiry::create([
            'property_id' => $this->propertyId,
            'requester_name' => $this->requester_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'enquiry_type' => $this->enquiry_type,
            'subject' => $this->subject,
            'description' => $this->description,
            'priority' => 'normal',
            'status' => 'new',
            'source' => 'website',
        ]);

        /*
        SEND EMAIL TO ADMIN
        */


        $settings = app(\App\Settings\SiteSettings::class);

        $emails = array_map('trim', explode(',', $settings->property_recipients));

        Mail::to($emails)
            ->send(new PropertyEnquiryAdminMail($enquiry));

        // Mail::to('vignesh@svdigital.ae')
        //     ->send(new PropertyEnquiryAdminMail($enquiry));

        /*
        SEND CONFIRMATION EMAIL TO CUSTOMER
        */

        Mail::to($this->email)
            ->send(new PropertyEnquiryCustomerMail($enquiry));

        /*
        SUCCESS MESSAGE
        */


        session()->flash('success', 'Your enquiry has been submitted successfully.');

        /*
        RESET FORM
        */

        $this->reset([
            'requester_name',
            'email',
            'phone',
            'enquiry_type',
            'subject',
            'description'
        ]);
    }

    public function render()
    {
        return view('livewire.property-enquiry-form');
    }
}
