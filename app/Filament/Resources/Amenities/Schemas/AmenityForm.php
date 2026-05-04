<?php

namespace App\Filament\Resources\Amenities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AmenityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_en')
                    ->required(),
                TextInput::make('name_ar')
                    ->default(null),
                FileUpload::make('icon')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('icons')
                    ->preserveFilenames()
                    ->downloadable()
                    ->maxFiles(1),
            ]);
    }
}
