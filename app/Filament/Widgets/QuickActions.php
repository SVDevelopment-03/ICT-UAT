<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected string $view = 'filament.widgets.quick-actions';

    protected static ?int $sort = 999;
    protected int|string|array $columnSpan = 'full';

    protected function getQuickActions(): array
    {
        $resources = [
            \App\Filament\Resources\News\NewsResource::class,
            \App\Filament\Resources\Careers\CareerResource::class,
            \App\Filament\Resources\Properties\PropertyResource::class,
            \App\Filament\Resources\Events\EventResource::class,
        ];

        $items = [];

        foreach ($resources as $resource) {

            if (! class_exists($resource)) {
                continue;
            }

            if (! $resource::canCreate()) {
                continue;
            }

            try {
                $items[] = [
                    'label' => match (class_basename($resource)) {
                        'NewsResource'     => 'Create News Article',
                        'CareerResource'   => ' Create Job Posting',
                        'PropertyResource' => 'Create Property Record',
                        'EventResource'    => 'Create Event',
                        default            => 'Create',
                    },
                    'url' => $resource::getUrl('create'),
                    'type' => match (class_basename($resource)) {
                        'NewsResource'     => 'news',
                        'CareerResource'   => 'career',
                        'PropertyResource' => 'property',
                        'EventResource'    => 'event',
                        default            => 'default',
                    },
                ];
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $items;
    }

    public static function canView(): bool
    {
        return true;
    }
}
