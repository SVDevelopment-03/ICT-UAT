<?php

namespace App\Filament\Resources\CareerApplications\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CareerApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('career_id')
                    ->relationship('career', 'title')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->default(null),
                TextInput::make('resume')
                    ->required(),
                Select::make('status')
                    ->options([
            'reviewed' => 'Reviewed',
            'interviewed' => 'Interviewed',
            'rejected' => 'Rejected',
            'hired' => 'Hired',
        ])
                    ->default('reviewed')
                    ->required(),
                DateTimePicker::make('applied_at')
                    ->required(),
            ]);
    }
}
