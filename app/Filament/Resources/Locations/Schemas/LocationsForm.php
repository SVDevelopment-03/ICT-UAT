<?php

namespace App\Filament\Resources\Locations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LocationsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_en')
                    ->label("Location Name(EN)")
                    ->required(),
                TextInput::make('name_ar')
                    ->label("Location Name(AR)")
                    ->default(null),
            ]);
    }
}
