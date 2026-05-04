<?php

namespace App\Filament\Resources\PropertyDevelopers\Pages;

use App\Filament\Resources\PropertyDevelopers\PropertyDevelopersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPropertyDevelopers extends ListRecords
{
    protected static string $resource = PropertyDevelopersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create New Property Developer'),
        ];
    }
}
