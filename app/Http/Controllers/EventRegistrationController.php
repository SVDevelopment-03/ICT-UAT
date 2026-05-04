<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    public function store(Request $request, Event $event)
    {
        // Block inactive or cancelled events
        if (! $event->is_active || $event->event_status === 'cancelled') {
            return back()->withErrors(__('Event is not available'));
        }

        // Capacity check
        if ($event->capacity) {
            $count = $event->registrations()->count();
            if ($count >= $event->capacity) {
                return back()->withErrors(__('Event is fully booked'));
            }
        }

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:30',
            'city' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:255',
        ]);

        EventRegistration::create([
            'event_id' => $event->id,
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'city'    => $data['city'],
            'message'    => $data['message'],
            'status'   => 'new',
        ]);

        return back()->with('success', __('Registration successful'));
    }
}
