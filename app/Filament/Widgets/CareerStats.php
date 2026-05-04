<?php

namespace App\Filament\Widgets;

use App\Models\Career;
use App\Models\CareerApplication;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CareerStats extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected function getColumns(): int
    {
        return 6;
    }
    protected function getStats(): array
    {

        return [

            Stat::make('Total Careers', Career::count())
                ->description('All job listings')
                ->color('primary'),

            Stat::make('Draft', Career::where('approval_status', 'draft')->count())
                ->description('Not submitted')
                ->color('gray'),

            Stat::make('Pending Approval', Career::where('approval_status', 'pending')->count())
                ->description('Waiting for review')
                ->color('warning'),

            Stat::make('Approved', Career::where('approval_status', 'approved')->count())
                ->description('Live jobs')
                ->color('success'),

            Stat::make('Total Applications', CareerApplication::count())
                ->description('All candidates')
                ->color('info'),

            // Stat::make('New Applications', CareerApplication::where('status', 'new')->count())
            //     ->description('Fresh resumes')
            //     ->color('primary'),

            // Stat::make('Shortlisted', CareerApplication::where('status', 'shortlisted')->count())
            //     ->color('warning'),

            // Stat::make('Hired', CareerApplication::where('status', 'hired')->count())
            //     ->color('success'),

            Stat::make(
                'Today Applications',
                CareerApplication::whereDate('applied_at', today())->count()
            )
                ->description('Submitted Today')
                ->color('danger'),
        ];
    }
}
