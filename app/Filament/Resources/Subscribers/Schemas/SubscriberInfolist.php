<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;

class SubscriberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                ComponentsSection::make('Subscriber Information')
                    ->icon('heroicon-o-envelope')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('email')
                            ->label('Email Address')
                            ->icon('heroicon-o-at-symbol')
                            ->copyable(),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn($state) => match ($state) {
                                'pending' => 'Pending Verification',
                                'active' => 'Active',
                            })
                            ->color(fn($state) => match ($state) {
                                'pending' => 'warning',
                                'active' => 'success',
                            }),

                    ]),

                ComponentsSection::make('Subscription Details')
                    ->icon('heroicon-o-calendar-days')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('created_at')
                            ->label('Submitted Date')
                            ->dateTime()
                            ->icon('heroicon-o-clock'),

                        TextEntry::make('confirmed_at')
                            ->label('Verified Date')
                            ->dateTime()
                            ->placeholder('Not verified yet')
                            ->icon('heroicon-o-check-circle'),

                    ]),

            ]);
    }
}
