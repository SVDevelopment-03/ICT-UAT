<?php

namespace App\Filament\Resources\WhistleReports\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Schemas\Components\Section as ComponentsSection;
use Filament\Schemas\Schema;

class WhistleReportInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                ComponentsSection::make('Report Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('reference_no')
                            ->label('Reference No')
                            ->copyable(),

                        TextEntry::make('status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'submitted' => 'warning',
                                'under_review' => 'info',
                                'resolved' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            }),

                        IconEntry::make('is_anonymous')
                            ->label('Anonymous')
                            ->boolean(),

                        TextEntry::make('incident_date')
                            ->date(),
                    ]),

                ComponentsSection::make('Reporter Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('first_name')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->is_anonymous ? 'Hidden (Anonymous)' : $record->first_name
                            ),

                        TextEntry::make('last_name')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->is_anonymous ? 'Hidden (Anonymous)' : $record->last_name
                            ),

                        TextEntry::make('phone')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->is_anonymous ? 'Hidden (Anonymous)' : $record->phone
                            ),

                        TextEntry::make('email')
                            ->label('Email address')
                            ->formatStateUsing(
                                fn($record) =>
                                $record->is_anonymous ? 'Hidden (Anonymous)' : $record->email
                            ),
                    ]),

                ComponentsSection::make('Alleged Violator Details')
                    ->columns(1)
                    ->schema([

                        TextEntry::make('violator_types')
                            ->label('Violator Type(s)')
                            ->formatStateUsing(
                                fn($state) =>
                                is_array($state) ? implode(', ', $state) : $state
                            )
                            ->wrap(),

                        TextEntry::make('violator_names')
                            ->label('Violator Name(s)')
                            ->wrap(),
                    ]),

                ComponentsSection::make('Allegation Information')
                    ->columns(1)
                    ->schema([

                        TextEntry::make('allegation_types')
                            ->label('Nature of Allegation')
                            ->formatStateUsing(
                                fn($state) =>
                                is_array($state) ? implode(', ', $state) : $state
                            )
                            ->wrap(),

                        TextEntry::make('how_found')
                            ->label('How Incident Was Discovered')
                            ->wrap(),

                        TextEntry::make('description')
                            ->label('Full Description')
                            ->columnSpanFull()
                            ->wrap(),
                    ]),

                ComponentsSection::make('Attachment')
                    ->schema([

                        TextEntry::make('attachment')
                            ->label('Attachment File')
                            ->formatStateUsing(
                                fn($state) =>
                                $state ? 'Download Attachment' : 'No Attachment'
                            )
                            ->url(
                                fn($record) =>
                                $record->attachment
                                    ? asset('storage/' . $record->attachment)
                                    : null
                            )
                            ->openUrlInNewTab(),
                    ]),

                ComponentsSection::make('System Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('created_at')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->dateTime(),
                    ]),
            ]);
    }
}
