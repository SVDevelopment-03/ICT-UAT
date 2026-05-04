<?php

namespace App\Filament\Resources\PropertyManagers\Pages;

use App\Filament\Resources\PropertyManagers\PropertyManagersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPropertyManagers extends EditRecord
{
    protected static string $resource = PropertyManagersResource::class;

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
