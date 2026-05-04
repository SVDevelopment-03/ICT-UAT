<?php

namespace App\Filament\Resources\ContactEnquiries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;

class ContactEnquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([


                ComponentsSection::make('Contact Details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Full Name'),

                        TextEntry::make('email')
                            ->label('Email Address')
                            ->copyable()
                            ->url(fn($record) => 'mailto:' . $record->email),

                        TextEntry::make('phone')
                            ->label('Phone Number')
                            ->copyable()
                            ->url(fn($record) => $record->phone ? 'tel:' . $record->phone : null),
                    ]),


                ComponentsSection::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->columnSpanFull(),
                    ]),


                ComponentsSection::make('Submission Info')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Submitted On')
                            ->formatStateUsing(
                                fn($state) =>
                                $state
                                    ? $state->format('d M Y, h:i A') . ' (' . $state->diffForHumans() . ')'
                                    : '-'
                            ),
                    ]),
            ]);
    }
}
