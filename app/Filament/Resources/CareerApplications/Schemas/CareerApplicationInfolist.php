<?php

namespace App\Filament\Resources\CareerApplications\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CareerApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([

                \Filament\Schemas\Components\Section::make()
                    ->schema([

                        // 🔹 JOB DETAILS
                        \Filament\Schemas\Components\Section::make('Job Details')
                            ->schema([
                                TextEntry::make('career.title.en')
                                    ->label('Job Title')
                                    ->weight('bold'),
                            ])
                            ->columns(1),

                        // 🔹 BASIC INFO
                        \Filament\Schemas\Components\Section::make('Basic Information')
                            ->schema([
                                TextEntry::make('name')->label('Full Name'),
                                TextEntry::make('email')
                                    ->label('Email')
                                    ->copyable(),

                                TextEntry::make('phone')
                                    ->label('Phone')
                                    ->copyable(),

                                TextEntry::make('current_location')
                                    ->label('Location'),
                            ])
                            ->columns(2),

                        // 🔹 PROFESSIONAL DETAILS
                        \Filament\Schemas\Components\Section::make('Professional Details')
                            ->schema([
                                TextEntry::make('experience')
                                    ->label('Experience')
                                    ->badge()
                                    ->color('info'),

                                TextEntry::make('current_job_title')
                                    ->label('Current Job Title'),

                                TextEntry::make('current_company')
                                    ->label('Current Company'),

                                TextEntry::make('notice_period')
                                    ->label('Notice Period')
                                    ->badge()
                                    ->color('warning'),
                            ])
                            ->columns(2),

                        // 🔹 LINKS
                        \Filament\Schemas\Components\Section::make('Links')
                            ->schema([
                                TextEntry::make('linkedin')
                                    ->label('LinkedIn Profile')
                                    ->formatStateUsing(fn() => 'View Profile')
                                    ->url(fn($record) => $record->linkedin)
                                    ->openUrlInNewTab(),

                                TextEntry::make('resume')
                                    ->label('Resume')
                                    ->formatStateUsing(fn() => 'Download Resume')
                                    ->url(fn($record) => asset('storage/' . $record->resume))
                                    ->openUrlInNewTab()
                                    ->badge()
                                    ->color('primary'),
                            ])
                            ->columns(2),

                        // // 🔹 CONSENT
                        // \Filament\Schemas\Components\Section::make('Consent')
                        //     ->schema([
                        //         TextEntry::make('consent')
                        //             ->label('User Consent')
                        //             ->formatStateUsing(fn($state) => $state ? 'Accepted' : 'Not Given')
                        //             ->badge()
                        //             ->color(fn($state) => $state ? 'success' : 'danger'),
                        //     ]),

                        // // 🔹 STATUS
                        // \Filament\Schemas\Components\Section::make('Application Status')
                        //     ->schema([
                        //         TextEntry::make('status')
                        //             ->badge()
                        //             ->color(fn($state) => match ($state) {
                        //                 'reviewed' => 'primary',
                        //                 'interviewed' => 'warning',
                        //                 'rejected' => 'danger',
                        //                 'hired' => 'success',
                        //                 default => 'gray',
                        //             }),
                        //     ]),

                        // 🔹 TIMELINE
                        \Filament\Schemas\Components\Section::make('Timeline')
                            ->schema([
                                TextEntry::make('applied_at')
                                    ->label('Applied On')
                                    ->dateTime(),

                                TextEntry::make('created_at')
                                    ->label('Created At')
                                    ->dateTime(),

                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime(),
                            ])
                            ->columns(3),

                    ])
                    ->columns(1),
            ]);
    }
}
