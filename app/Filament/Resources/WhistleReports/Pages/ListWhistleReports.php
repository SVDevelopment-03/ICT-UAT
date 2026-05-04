<?php

namespace App\Filament\Resources\WhistleReports\Pages;

use App\Filament\Resources\WhistleReports\WhistleReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWhistleReports extends ListRecords
{
    protected static string $resource = WhistleReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
