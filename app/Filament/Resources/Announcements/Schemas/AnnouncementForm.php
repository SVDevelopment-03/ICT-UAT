<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')

                    ->required()
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->default(null)
                    ->columnSpanFull(),

                Select::make('departments')
                    ->relationship('departments', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Select::make('priority')
                    ->options(['high' => 'High', 'normal' => 'Normal', 'low' => 'Low'])
                    ->default('normal')
                    ->required(),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                        'expired' => 'Expired',
                        'archived' => 'Archived',
                    ])
                    ->default('draft')
                    ->required(),
                // DateTimePicker::make('start_date')
                //     ->minDate(now())
                //     ->seconds(false)
                //     ->displayFormat('Y-m-d H:i')
                //     ->format('Y-m-d H:i')
                //     ->required(),

                // DateTimePicker::make('end_date')
                //     ->minDate(now())
                //     ->after('start_date')
                //     ->seconds(false)
                //     ->displayFormat('Y-m-d H:i')
                //     ->format('Y-m-d H:i')
                //     ->required(),

                DateTimePicker::make('start_date')
                    // Subtracted 1 minute to account for the time spent filling the form
                    ->minDate(now()->subMinute()->second(0))
                    ->seconds(false)
                    ->minutesStep(1)
                    ->displayFormat('d-m-Y h:i A')
                    ->format('Y-m-d H:i')
                    ->required(),

                DateTimePicker::make('end_date')
                    ->minDate(now()->subMinute()->second(0))
                    ->after('start_date')
                    ->seconds(false)
                    ->minutesStep(1)
                    ->displayFormat('d-m-Y h:i A')
                    ->format('Y-m-d H:i')
                    ->required(),
                Hidden::make('created_by')
                    ->default(fn() => Filament::auth()->id()),
            ]);
    }
}
