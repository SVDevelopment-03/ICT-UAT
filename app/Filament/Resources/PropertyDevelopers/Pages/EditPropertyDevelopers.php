<?php

namespace App\Filament\Resources\PropertyDevelopers\Pages;

use App\Filament\Resources\PropertyDevelopers\PropertyDevelopersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPropertyDevelopers extends EditRecord
{
    protected static string $resource = PropertyDevelopersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Archive Record'),
        ];
    }
    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Save Record');
    }
}
