<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use Mansoor\FilamentVersionable\RevisionsPage;

class PropertyRevisions extends RevisionsPage
{
    protected static string $resource = PropertyResource::class;

    /*
    |--------------------------------------------------------------------------
    | Strip HTML from RichEditor fields
    |--------------------------------------------------------------------------
    */
    public function shouldStripTags(): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Format JSON / Array fields properly
    |--------------------------------------------------------------------------
    */
    protected function getFormattedValue(string $attribute, mixed $value): mixed
    {
        if (is_array($value)) {

            // Multi-language support
            if (isset($value['en'])) {
                return $value['en'];
            }

            // Gallery JSON arrays
            if (isset($value[0])) {
                return collect($value)->implode(', ');
            }
        }

        return $value;
    }
}
