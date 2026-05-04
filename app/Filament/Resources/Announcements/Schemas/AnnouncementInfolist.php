<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section as ComponentsSection;

class AnnouncementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // 🔹 Basic Info
                ComponentsSection::make('Announcement Information')
                    ->icon('heroicon-o-megaphone')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('title')
                            ->label('Title')
                            ->icon('heroicon-o-document-text')
                            ->weight('bold'),

                        TextEntry::make('priority')
                            ->label('Priority')
                            ->badge()
                            ->formatStateUsing(fn($state) => ucfirst($state))
                            ->color(fn($state) => match ($state) {
                                'high' => 'danger',
                                'normal' => 'warning',
                                'low' => 'gray',
                                default => 'gray',
                            }),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn($state) => ucfirst($state))
                            ->color(fn($state) => match ($state) {
                                'draft' => 'gray',
                                'published' => 'success',
                                'scheduled' => 'warning',
                                'expired' => 'danger',
                                default => 'gray',
                            }),

                        TextEntry::make('created_by')
                            ->label('Created By')
                            ->icon('heroicon-o-user')
                            ->formatStateUsing(fn($state, $record) => $record->creator?->name ?? 'N/A'),

                    ]),

                // 🔹 Schedule Info
                ComponentsSection::make('Schedule Details')
                    ->icon('heroicon-o-calendar-days')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('start_date')
                            ->label('Start Date')
                            ->dateTime()
                            ->placeholder('Immediate')
                            ->icon('heroicon-o-play'),

                        TextEntry::make('end_date')
                            ->label('End Date')
                            ->dateTime()
                            ->placeholder('No Expiry')
                            ->icon('heroicon-o-stop'),

                    ]),

                // 🔹 Meta Info
                ComponentsSection::make('Meta Information')
                    ->icon('heroicon-o-clock')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime(),

                    ]),

            ]);
    }
}
