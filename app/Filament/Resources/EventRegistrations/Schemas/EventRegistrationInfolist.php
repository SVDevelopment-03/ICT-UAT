<?php

namespace App\Filament\Resources\EventRegistrations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Schema;
use Carbon\Carbon;
use Filament\Schemas\Components\Section as ComponentsSection;

class EventRegistrationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                // 🔥 EVENT DETAILS
                ComponentsSection::make('Event Details')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('event.title.en')
                            ->label('Event Name'),

                        TextEntry::make('event.event_date')
                            ->label('Event Date')
                            ->formatStateUsing(
                                fn($state) =>
                                $state ? Carbon::parse($state)->format('d M Y') : '-'
                            ),

                        TextEntry::make('event.start_time')
                            ->label('Start Time')
                            ->formatStateUsing(
                                fn($state) =>
                                $state ? Carbon::parse($state)->format('h:i A') : '-'
                            ),

                        TextEntry::make('event.end_time')
                            ->label('End Time')
                            ->formatStateUsing(
                                fn($state) =>
                                $state ? Carbon::parse($state)->format('h:i A') : '-'
                            ),

                        TextEntry::make('event.location.en')
                            ->label('Venue')
                            ->columnSpanFull(),

                        TextEntry::make('event.capacity')
                            ->label('Capacity'),
                    ]),

                // 👤 USER DETAILS
                ComponentsSection::make('Participant Details')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('name'),

                        TextEntry::make('email')
                            ->label('Email'),

                        TextEntry::make('phone'),

                        TextEntry::make('city'),

                        TextEntry::make('attendees_count')
                            ->label('Attendees'),

                        TextEntry::make('status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'new' => 'primary',
                                'confirmed' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                    ]),

                // 🎟 REGISTRATION INFO
                ComponentsSection::make('Registration Info')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('registration_code')
                            ->label('Registration Code')
                            ->copyable()
                            ->badge()
                            ->color('success'),

                        TextEntry::make('created_at')
                            ->label('Registered On')
                            ->dateTime(),

                    ]),

                // 📝 MESSAGE
                ComponentsSection::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->placeholder('No message provided')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
