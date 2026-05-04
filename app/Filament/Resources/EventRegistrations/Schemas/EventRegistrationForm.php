<?php

namespace App\Filament\Resources\EventRegistrations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EventRegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('event_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('city'),
                TextInput::make('message'),
                Select::make('status')
                    ->options(['new' => 'New', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'])
                    ->default('new')
                    ->required(),
                Textarea::make('meta')
                    ->columnSpanFull(),
                TextInput::make('attendees_count')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('registration_code'),
            ]);
    }
}
