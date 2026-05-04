<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\App;
use Carbon\Carbon;

class EventController extends Controller
{

    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('approval', function ($q) {
                $q->where('status', 'approved');
            })
            ->firstOrFail();

        return view('pages.events.show', compact('event'));
    }

    public function index()
    {
        $events = Event::with('type')
            ->where('is_active', true)
            ->whereHas('approval', function ($q) {
                $q->where('status', 'approved');
            })
            ->latest()
            ->get()
            ->map(function ($event) {

                // $location = is_array($event->location)
                //     ? ($event->location[App::getLocale()] ?? reset($event->location))
                //     : $event->location;

                $location = is_array($event->location)
                    ? ($event->location[App::getLocale()] ?? array_values($event->location)[0] ?? '')
                    : $event->location;

                return [
                    'id' => $event->id,

                    // 'title' => is_array($event->title)
                    //     ? ($event->title[App::getLocale()] ?? reset($event->title))
                    //     : $event->title,



                    'title' => is_array($event->title)
                        ? ($event->title[App::getLocale()] ?? array_values($event->title)[0] ?? '')
                        : $event->title,

                    'date' => $event->event_date
                        ? Carbon::parse($event->event_date)->format('F d, Y')
                        : null,

                    'month' => $event->event_date
                        ? Carbon::parse($event->event_date)->format('m')
                        : null,

                    'monthLabel' => $event->event_date
                        ? Carbon::parse($event->event_date)->format('F')
                        : null,

                    'type' => optional($event->type)
                        ? (
                            is_array($event->type->name)
                            ? ($event->type->name[App::getLocale()] ?? reset($event->type->name))
                            : $event->type->name
                        )
                        : '',

                    'location' => strtolower(str_replace(' ', '-', $location ?? '')),
                    'locationLabel' => $location ?? '',

                    'image' => $event->featuredImage?->url
                        ? asset($event->featuredImage?->url)
                        : asset('images/event-1.png'),

                    'description' => Str::limit(
                        is_array($event->description)
                            ? ($event->description[App::getLocale()] ?? '')
                            : ($event->description ?? ''),
                        120
                    ),

                    'slug' => $event->slug,
                ];
            });


        $types = \App\Models\EventType::get()
            ->map(function ($type) {
                return is_array($type->name)
                    ? ($type->name[App::getLocale()] ?? reset($type->name))
                    : $type->name;
            })
            ->toArray();


        $months = $events
            ->filter(fn($e) => $e['month'] && $e['monthLabel'])
            ->mapWithKeys(fn($e) => [$e['month'] => $e['monthLabel']])
            ->unique();


        $locations = $events
            ->filter(fn($e) => $e['location'] && $e['locationLabel'])
            ->mapWithKeys(fn($e) => [$e['location'] => $e['locationLabel']])
            ->unique();

        return view('pages.events.index', [
            'events' => $events->values()->toArray(),
            'types' => $types,
            'months' => $months,
            'locations' => $locations,
        ]);
    }
}
