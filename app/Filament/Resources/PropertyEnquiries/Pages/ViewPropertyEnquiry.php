<?php

namespace App\Filament\Resources\PropertyEnquiries\Pages;

use App\Filament\Resources\PropertyEnquiries\PropertyEnquiryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPropertyEnquiry extends ViewRecord
{
    protected static string $resource = PropertyEnquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make()
            //     ->label("Update Status"),
        ];
    }
}
