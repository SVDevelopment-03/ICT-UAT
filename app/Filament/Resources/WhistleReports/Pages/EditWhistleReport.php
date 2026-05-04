<?php

namespace App\Filament\Resources\WhistleReports\Pages;

use App\Filament\Resources\WhistleReports\WhistleReportResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditWhistleReport extends EditRecord
{
    protected static string $resource = WhistleReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
