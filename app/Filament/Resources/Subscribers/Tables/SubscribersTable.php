<?php

namespace App\Filament\Resources\Subscribers\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;

class SubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('Subscriber ID')
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable(),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'pending' => 'Pending Verification',
                        'active' => 'Active',
                    })
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                    ]),

                TextColumn::make('created_at')
                    ->label('Subscribed Date')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('confirmed_at')
                    ->label('Email Verified Date')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Not verified yet'),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending Verification',
                        'active' => 'Active',
                    ]),
            ])

            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])

            // Export all leads
            ->headerActions([
                ExportAction::make()
                    ->label('Export Subscribers')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withColumns([
                                Column::make('id')->heading('Subscriber ID'),
                                Column::make('email')->heading('Email Address'),
                                Column::make('status')->heading('Status'),
                                Column::make('created_at')->heading('Subscribed Date'),
                                Column::make('confirmed_at')->heading('Email Verified Date'),
                            ])
                    ])
            ])

            // Export selected leads
            ->bulkActions([
                ExportBulkAction::make(),
                DeleteBulkAction::make(),
            ]);
    }
}
