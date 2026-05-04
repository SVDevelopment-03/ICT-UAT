<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use App\Models\EventRegistration;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventStats extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected function getColumns(): int
    {
        return 6;
    }
    protected function getStats(): array
    {
        $now = now();

        $events = Event::where('status', 'published')->get();

        $upcoming = 0;
        $ongoing = 0;
        $closed = 0;

        foreach ($events as $event) {

            if (!$event->event_date) {
                continue;
            }

            $start = $event->start_time
                ? $event->event_date->copy()->setTimeFromTimeString($event->start_time)
                : $event->event_date->copy()->startOfDay();

            $end = $event->end_time
                ? $event->event_date->copy()->setTimeFromTimeString($event->end_time)
                : $event->event_date->copy()->endOfDay();

            if ($now->lt($start)) {
                $upcoming++;
            } elseif ($now->between($start, $end)) {
                $ongoing++;
            } else {
                $closed++;
            }
        }

        return [

            Stat::make('Total Events', Event::count())
                ->color('primary'),

            Stat::make(
                'Pending Approval',
                Event::where('status', 'pending')->count()
            )->color('warning'),

            Stat::make(
                'Approved',
                Event::where('status', 'published')->count()
            )->color('success'),

            Stat::make('Upcoming', $upcoming)
                ->color('info'),

            Stat::make('Ongoing', $ongoing)
                ->color('success'),

            Stat::make('Closed', $closed)
                ->color('danger'),

            Stat::make(
                'Total Registrations',
                EventRegistration::count()
            )->color('primary'),
        ];
    }
}
