<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class ContentApprovals extends Widget
{
    use HasWidgetShield;
    protected string $view = 'filament.widgets.content-approvals';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 40; // Above QuickActions

    protected function getPendingItems(): array
    {
        $modules = [
            [
                'model' => \App\Models\News::class,
                'resource' => \App\Filament\Resources\News\NewsResource::class,
                'label' => 'News',
                'title_field' => 'title',
            ],
            [
                'model' => \App\Models\Career::class,
                'resource' => \App\Filament\Resources\Careers\CareerResource::class,
                'label' => 'Career',
                'title_field' => 'title',
            ],
            [
                'model' => \App\Models\Property::class,
                'resource' => \App\Filament\Resources\Properties\PropertyResource::class,
                'label' => 'Property',
                'title_field' => 'name_en',
            ],
            [
                'model' => \App\Models\Event::class,
                'resource' => \App\Filament\Resources\Events\EventResource::class,
                'label' => 'Event',
                'title_field' => 'title',
            ],
        ];

        $latestRecord = null;
        $latestModule = null;

        foreach ($modules as $module) {

            if (! class_exists($module['model'])) {
                continue;
            }

            if (! $module['resource']::canViewAny()) {
                continue;
            }

            // 🔥 Only pending approvals
            $record = $module['model']::whereHas('approval', function ($query) {
                $query->where('status', '=', 'pending');
            })
                ->with('approval')
                ->orderByDesc('created_at')
                ->first();

            if (! $record) {
                continue;
            }

            // Pick the newest pending across modules
            if (! $latestRecord || $record->created_at > $latestRecord->created_at) {
                $latestRecord = $record;
                $latestModule = $module;
            }
        }

        // If nothing pending → return empty
        if (! $latestRecord || ! $latestRecord->approval) {
            return [];
        }

        // Double safety check
        if ($latestRecord->approval->status !== 'pending') {
            return [];
        }

        $rawTitle = $latestRecord->{$latestModule['title_field']} ?? 'Untitled';

        if (is_array($rawTitle)) {
            $rawTitle = reset($rawTitle);
        }

        $submittedBy = User::find($latestRecord->approval->created_by)?->name ?? 'N/A';

        return [[
            'title' => (string) $rawTitle,
            'module' => $latestModule['label'],
            'submitted_by' => $submittedBy,
            'date' => optional($latestRecord->approval->created_at)->format('Y-m-d H:i'),
            'review_url' => $latestModule['resource']::getUrl('edit', [
                'record' => $latestRecord,
            ]),
        ]];
    }
}
