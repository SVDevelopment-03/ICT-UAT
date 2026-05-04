<?php

namespace App\Filament\Widgets;

use App\Models\Career;
use App\Models\Delegation;
use App\Models\Department;
use App\Models\Event;
use App\Models\News;
use App\Models\Property;
use App\Models\PropertyEnquiry;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        return [

            Stat::make('Total Departments', Department::count())
                ->description('Departments')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary')
                ->url('/admin/departments'),

            Stat::make('Total Users', User::count())
                ->description('Users')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->url('/admin/users'),

            Stat::make('Total Properties', Property::count())
                ->description('Properties')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('primary')
                ->url('/admin/properties'),

            Stat::make('Total Events', Event::count())
                ->description('Events')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary')
                ->url('/admin/events'),

            Stat::make('Total News', News::count())
                ->description('News')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary')
                ->url('/admin/news'),

            Stat::make('Total Jobs', Career::count())
                ->description('Jobs')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary')
                ->url('/admin/careers'),

            Stat::make('Total Enquiries', PropertyEnquiry::count())
                ->description('Enquiries')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('primary')
                ->url('/admin/property-enquiries'),

            Stat::make(
                'Active Delegations',
                Delegation::where('is_active', 1)->count()
            )
                ->description('Delegations')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->url('/admin/delegations'),
        ];
    }
}
