<?php

namespace App\Livewire;

use App\Mail\EventRegistrationAdminMail;
use App\Mail\EventRegistrationSuccessMail;
use Livewire\Component;
use App\Models\EventRegistration;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;

class EventRegister extends Component
{
    protected $listeners = [
        'open-event-register' => 'openModal',

    ];

    public $eventId;


    public $name = '';
    public $email = '';
    public $phone = '';
    public $city = '';
    public $message = '';
    public $attendees_count = 1;
    public $company = '';
    public $consent = false;

    public $showModal = false;
    public $submitted = false;

    protected $rules = [
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|max:255',
        'phone'   => 'required|string|max:20',
        'city'    => 'nullable|string|max:255',
        'message' => 'nullable|string|max:1000',
        'attendees_count' => 'required|integer|min:1|max:5',
    ];

    public function openModal()
    {
        $this->resetErrorBag();
        $this->resetValidation();

        $this->submitted = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }



    public function submit()
    {
        $this->validate();


        $event = Event::findOrFail($this->eventId);


        $exists = EventRegistration::where('event_id', $this->eventId)
            ->where('email', $this->email)
            ->exists();

        if ($exists) {
            $this->addError('email', 'You have already registered for this event.');
            return;
        }


        $totalBooked = EventRegistration::where('event_id', $this->eventId)
            ->sum('attendees_count');

        $remaining = $event->capacity - $totalBooked;

        if ($remaining <= 0) {
            $this->addError('attendees_count', 'Event is fully booked.');
            return;
        }

        if ($this->attendees_count > $remaining) {
            $this->addError('attendees_count', "Only {$remaining} seats remaining.");
            return;
        }


        $registration = EventRegistration::create([
            'event_id' => $this->eventId,
            'name'     => $this->name,
            'email'    => $this->email,
            'phone'    => $this->phone,
            'city'     => $this->city,
            'message'  => $this->message,
            'attendees_count' => $this->attendees_count,
            'company' => $this->company,
            'consent' => $this->consent,
        ]);


        $data = [
            'event_name' => $event->title['en'] ?? 'Event',
            'event_date' => $event->event_date,
            'start_time' => $event->start_time,
            'end_time'   => $event->end_time,
            'location'   => $event->location['en'] ?? '',
            'registration_code' => $registration->registration_code ?? '',
            'attendees' => $this->attendees_count,
            'crm_url'   => url('/admin/event-registrations/'),
        ];


        $settings = app(\App\Settings\SiteSettings::class);
        $emails = array_map('trim', explode(',', $settings->career_recipients));


        // ✅ Send confirmation to USER
        Mail::to($this->email)
            ->send(new EventRegistrationSuccessMail($registration));

        // ✅ Send notification to ADMIN
        Mail::to($emails)
            ->send(new EventRegistrationAdminMail($data));


        $this->reset([
            'name',
            'email',
            'phone',
            'city',
            'message',
            'attendees_count',
            'company',
            'consent',
        ]);

        $this->submitted = true;
    }

    public function getRemainingSeatsProperty()
    {
        if (!$this->eventId) return 0;

        $event = Event::find($this->eventId);

        if (!$event) return 0;

        $totalBooked = EventRegistration::where('event_id', $this->eventId)
            ->sum('attendees_count');

        return max($event->capacity - $totalBooked, 0);
    }

    public function render()
    {
        return view('livewire.event-register');
    }
}
