<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        Notification::make("New Page")
            ->body("The Page has been Created ")
            ->success()
            ->sendToDatabase(auth()->user());

        return parent::mutateFormDataBeforeSave($data);
    }
}
