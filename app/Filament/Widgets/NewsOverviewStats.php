<?php

namespace App\Filament\Widgets;

use App\Models\News;
use App\Models\NewsCategory;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NewsOverviewStats extends StatsOverviewWidget
{
    use HasWidgetShield;
    protected function getColumns(): int
    {
        return 6;
    }
    protected function getStats(): array
    {
        return [

            /* =======================
               BASIC COUNTS
            ======================== */

            Stat::make('Total News', NewsCategory::count())
                ->color('primary'),

            Stat::make(
                'Published',
                News::where('status', 'published')->count()
            )->color('success'),

            Stat::make(
                'Pending',
                News::where('status', 'pending')->count()
            )->color('warning'),

            Stat::make(
                'Draft',
                News::where('status', 'draft')->count()
            )->color('gray'),

            /* =======================
               SCHEDULED NEWS
            ======================== */

            Stat::make(
                'Scheduled',
                News::where('status', 'published')
                    ->where('published_at', '>', now())
                    ->count()
            )->color('info'),

            /* =======================
               TIME BASED
            ======================== */

            Stat::make(
                'Published Today',
                News::where('status', 'published')
                    ->whereDate('published_at', today())
                    ->count()
            )->color('success'),

            // Stat::make(
            //     'This Month',
            //     News::where('status', 'published')
            //         ->whereMonth('published_at', now()->month)
            //         ->whereYear('published_at', now()->year)
            //         ->count()
            // )->color('primary'),

            /* =======================
               ARCHIVED (Soft Deleted)
            ======================== */


        ];
    }
}
