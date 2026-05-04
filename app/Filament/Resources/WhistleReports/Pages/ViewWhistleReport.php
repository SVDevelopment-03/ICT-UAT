<?php

namespace App\Filament\Resources\WhistleReports\Pages;

use App\Filament\Resources\WhistleReports\WhistleReportResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewWhistleReport extends ViewRecord
{
    protected static string $resource = WhistleReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
