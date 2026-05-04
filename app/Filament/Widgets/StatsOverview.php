<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Attendance;
use App\Models\Career;
use App\Models\Department;
use App\Models\CareerApplication;
use App\Models\Event;
use App\Models\LeaveRequest;
use App\Models\News;
use App\Models\Property;
use App\Models\PropertyEnquiry;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Laravel\Prompts\Concerns\Events;

class StatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected ?string $pollingInterval = '60s';
    protected function getColumns(): int
    {
        return 6;
    }
    protected function getStats(): array
    {
        return [
            Stat::make('Departments', Department::count())
                ->description('Total departments')

                ->color('info'),
            Stat::make('Users', User::count())
                ->description('Total Users')

                ->color('info'),
            // Stat::make('Properties', Property::count())
            //     ->description('Total Properties')

            // ->color('gray'),
            // Stat::make('Enquiries', PropertyEnquiry::count())
            //     ->description('Total Enquiries')

            // ->color('gray'),
            Stat::make('News', News::count())
                ->description('Total News')

                ->color('info'),
            Stat::make('Events', Event::count())
                ->description('Total Events')

                ->color('info'),
            Stat::make('Jobs', Career::count())
                ->description('Total Jobs')

                ->color('info'),
            Stat::make('Job Applications', CareerApplication::count())
                ->description('Total Applications')
                ->color('info'),

        ];
    }
}
