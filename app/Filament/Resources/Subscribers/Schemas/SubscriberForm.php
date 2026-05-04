<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'active' => 'Active'])
                    ->default('pending')
                    ->required(),
                TextInput::make('source')
                    ->default(null),
                DateTimePicker::make('confirmed_at'),
            ]);
    }
}
