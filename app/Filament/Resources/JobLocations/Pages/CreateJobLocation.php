<?php

namespace App\Filament\Resources\JobLocations\Pages;

use App\Filament\Resources\JobLocations\JobLocationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobLocation extends CreateRecord
{
    protected static string $resource = JobLocationResource::class;
}
