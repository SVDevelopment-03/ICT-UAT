<?php

namespace App\Filament\Resources\CareerApplications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CareerApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                // JOB TITLE
                TextColumn::make('career.title.en')
                    ->label('Job')
                    ->sortable()
                    ->searchable(),

                // NAME
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                // EMAIL
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                // PHONE
                TextColumn::make('phone')
                    ->searchable()
                    ->copyable(),

                // LOCATION
                TextColumn::make('current_location')
                    ->label('Location')
                    ->searchable(),

                // EXPERIENCE
                TextColumn::make('experience')
                    ->label('Experience (in years)')
                    ->badge()
                    ->color('info'),

                // JOB TITLE
                TextColumn::make('current_job_title')
                    ->label('Job Title')
                    ->limit(20)
                    ->tooltip(fn($record) => $record->current_job_title),

                // COMPANY
                TextColumn::make('current_company')
                    ->label('Company')
                    ->limit(20)
                    ->tooltip(fn($record) => $record->current_company),

                // LINKEDIN (CLICKABLE)
                TextColumn::make('linkedin')
                    ->label('LinkedIn')
                    ->formatStateUsing(fn($state) => 'View Profile')
                    ->url(fn($record) => $record->linkedin, true)
                    ->openUrlInNewTab(),

                // NOTICE PERIOD
                TextColumn::make('notice_period')
                    ->label('Notice Period (in days)')
                    ->badge()
                    ->color('warning'),

                // RESUME
                TextColumn::make('resume')
                    ->label('Resume')
                    ->formatStateUsing(fn($state) => 'Download')
                    ->url(fn($record) => asset('storage/' . $record->resume), true)
                    ->openUrlInNewTab(),
                SelectColumn::make('status')
                    ->options([
                        'new' => 'New',
                        'reviewed' => 'Reviewed',
                        'interviewed' => 'Interviewed',
                        'rejected' => 'Rejected',
                        'hired' => 'Hired',
                    ])
                    ->selectablePlaceholder(false),

                // APPLIED DATE
                TextColumn::make('applied_at')
                    ->label('Applied On')
                    ->dateTime()
                    ->sortable(),

                // CREATED
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // UPDATED
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
