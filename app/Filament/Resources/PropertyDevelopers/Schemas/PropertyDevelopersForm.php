<?php

namespace App\Filament\Resources\PropertyDevelopers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PropertyDevelopersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_en')
                    ->label("Property Developers(EN)")
                    ->required(),
                TextInput::make('name_ar')
                    ->label("Property Developers(AR)")
                    ->default(null),
            ]);
    }
}
