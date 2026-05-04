<?php

namespace App\Filament\Resources\WhistleReports\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class WhistleReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                TextColumn::make('reference_no')
                    ->label('Reference')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                IconColumn::make('is_anonymous')
                    ->label('Anonymous')
                    ->boolean(),

                TextColumn::make('first_name')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->is_anonymous ? 'Hidden' : $record->first_name
                    )
                    ->searchable(),

                TextColumn::make('last_name')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->is_anonymous ? 'Hidden' : $record->last_name
                    )
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->formatStateUsing(
                        fn($record) =>
                        $record->is_anonymous ? 'Hidden' : $record->email
                    )
                    ->searchable(),

                TextColumn::make('violator_types')
                    ->label('Violator Type')
                    ->formatStateUsing(
                        fn($state) =>
                        is_array($state) ? implode(', ', $state) : $state
                    )
                    ->wrap(),

                TextColumn::make('violator_names')
                    ->label('Violator Name')
                    ->wrap(),

                TextColumn::make('allegation_types')
                    ->label('Allegation')
                    ->formatStateUsing(
                        fn($state) =>
                        is_array($state) ? implode(', ', $state) : $state
                    )
                    ->wrap(),

                TextColumn::make('incident_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('attachment')
                    ->label('Attachment')
                    ->formatStateUsing(
                        fn($state) =>
                        $state ? 'Download' : '—'
                    )
                    ->url(
                        fn($record) =>
                        $record->attachment
                            ? asset('storage/' . $record->attachment)
                            : null
                    )
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->openUrlInNewTab(),

                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'submitted',
                        'info' => 'under_review',
                        'success' => 'resolved',
                        'danger' => 'rejected',
                    ])
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'submitted' => 'Submitted',
                        'under_review' => 'Under Review',
                        'resolved' => 'Resolved',
                        'rejected' => 'Rejected',
                    ]),

                TernaryFilter::make('is_anonymous')
                    ->label('Anonymous'),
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
