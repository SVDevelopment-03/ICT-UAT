<?php

namespace App\Filament\Resources\PropertyTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PropertyTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_en')
                    ->label("Property Type Name (EN)")
                    ->required()
                    ->live(onBlur: true) // Updates the state when you leave the field (or use ->live() for every keystroke)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                TextInput::make('name_ar')
                    ->label("Property Type Name (AR)")
                    ->required(),
                TextInput::make('meta_en')
                    ->label("Meta Title (EN)")
                    ->default(null),
                TextInput::make('meta_ar')
                    ->label("Meta Title (AR)")
                    ->default(null),
                TextInput::make('meta_desc_en')
                    ->label("Meta Description (EN)")
                    ->default(null),
                TextInput::make('meta_desc_ar')
                    ->label("Meta Description (AR)")
                    ->default(null),
                TextInput::make('meta_keywords')
                    ->label("Meta Keywords")
                    ->default(null),
                TextInput::make('slug')
                    ->default(null),
            ]);
    }
}
