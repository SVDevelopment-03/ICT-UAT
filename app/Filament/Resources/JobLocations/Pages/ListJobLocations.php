<?php

namespace App\Filament\Resources\JobLocations\Pages;

use App\Filament\Resources\JobLocations\JobLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJobLocations extends ListRecords
{
    protected static string $resource = JobLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
