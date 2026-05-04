<?php

namespace App\Filament\Widgets;

use App\Models\Property;
use App\Models\PropertyEnquiry;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PropertyStats extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected function getColumns(): int
    {
        return 5;
    }
    protected function getStats(): array
    {
        return [

            /* =======================
               PROPERTY OVERVIEW
            ======================== */

            Stat::make('Total Properties', Property::count())
                ->color('primary'),

            Stat::make(
                'Published Records',
                Property::where('status', 'published')->count()
            )->color('success'),

            // Stat::make(
            //     'Draft',
            //     Property::where('status', 'draft')->count()
            // )->color('gray'),

            // Stat::make(
            //     'Pending',
            //     Property::where('status', 'pending')->count()
            // )->color('warning'),

            // Stat::make(
            //     'Featured',
            //     Property::where('is_featured', true)->count()
            // )->color('info'),

            // Stat::make(
            //     'Trending',
            //     Property::where('is_trending', true)->count()
            // )->color('danger'),

            Stat::make(
                'Archived Records',
                Property::onlyTrashed()->count()
            )->color('danger'),

            /* =======================
               HANDOVER STATUS
            ======================== */

            // Stat::make(
            //     'Upcoming Handover',
            //     Property::whereDate('handover_date', '>', now())->count()
            // )->color('warning'),

            // Stat::make(
            //     'Completed',
            //     Property::whereDate('handover_date', '<=', now())->count()
            // )->color('success'),

            /* =======================
               ENQUIRIES
            ======================== */

            Stat::make(
                'Total Enquiries',
                PropertyEnquiry::count()
            )->color('primary'),

            // Stat::make(
            //     'New Enquiries',
            //     PropertyEnquiry::where('status', 'new')->count()
            // )->color('warning'),

            // Stat::make(
            //     'Contacted',
            //     PropertyEnquiry::where('status', 'contacted')->count()
            // )->color('info'),

            // Stat::make(
            //     'Converted',
            //     PropertyEnquiry::where('status', 'converted')->count()
            // )->color('success'),

            // Stat::make(
            //     'Today Enquiries',
            //     PropertyEnquiry::whereDate('created_at', today())->count()
            // )->color('danger'),

            // Stat::make(
            //     'This Month',
            //     PropertyEnquiry::whereMonth('created_at', now()->month)
            //         ->whereYear('created_at', now()->year)
            //         ->count()
            // )->color('primary'),
        ];
    }
}
