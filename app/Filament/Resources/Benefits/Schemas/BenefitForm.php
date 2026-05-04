<?php

namespace App\Filament\Resources\Benefits\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class BenefitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Language')
                    ->tabs([
                        Tab::make('English')
                            ->schema([
                                TextInput::make('title.en')
                                    ->label('Title (EN)')
                                    ->required()
                                    ->columnSpanFull(),

                                Textarea::make('description.en')
                                    ->label('Description (EN)')
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Arabic')
                            ->schema([
                                TextInput::make('title.ar')
                                    ->label('Title (AR)')
                                    ->columnSpanFull(),

                                Textarea::make('description.ar')
                                    ->label('Description (AR)')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
