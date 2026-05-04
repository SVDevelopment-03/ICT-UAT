<?php

namespace App\Filament\Resources\JobLocations\Pages;

use App\Filament\Resources\JobLocations\JobLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJobLocation extends EditRecord
{
    protected static string $resource = JobLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
