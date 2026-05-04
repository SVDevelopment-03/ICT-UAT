<?php

namespace App\Filament\Resources\PropertyManagers\Pages;

use App\Filament\Resources\PropertyManagers\PropertyManagersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPropertyManagers extends ListRecords
{
    protected static string $resource = PropertyManagersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create New Property Manager'),
        ];
    }
}
