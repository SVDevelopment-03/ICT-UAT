<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('departments.name')
                    ->label('Departments')
                    ->badge(),
                TextColumn::make('priority')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'high' => 'danger',
                        'normal' => 'warning',
                        'low' => 'gray',
                    }),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'scheduled' => 'warning',
                        'expired' => 'danger',
                        'archived' => 'secondary',
                        default => 'gray',
                    }),
                TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('creator.name')
                    ->label('Created By')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                        'expired' => 'Expired',
                    ]),

                SelectFilter::make('departments')
                    ->relationship('departments', 'name'),

                SelectFilter::make('priority')
                    ->options([
                        'high' => 'High',
                        'normal' => 'Normal',
                        'low' => 'Low',
                    ])
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),



                Action::make('publish')
                    ->action(fn($record) => $record->update(['status' => 'published']))
                    ->visible(fn($record) => $record->status !== 'published'),

                Action::make('archive')
                    ->action(fn($record) => $record->update(['status' => 'archived'])),

                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
