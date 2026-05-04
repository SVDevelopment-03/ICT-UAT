<?php

namespace App\Filament\Resources\EventRegistrations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventRegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')

            ->columns([


                TextColumn::make('registration_code')
                    ->label("Registration Code"),
                TextColumn::make('event.title.en')
                    ->label('Event Name')
                    ->searchable(),

                TextColumn::make('name')->searchable(),

                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),

                TextColumn::make('phone')->searchable(),

                TextColumn::make('city')->searchable(),

                // ✅ Attendees count
                TextColumn::make('attendees_count')
                    ->label('Attendees')
                    ->badge()
                    ->color('info'),

                // ✅ Event capacity
                TextColumn::make('event.capacity')
                    ->label('Capacity'),

                // ✅ Total booked
                TextColumn::make('total_booked')
                    ->label('Total Booked')
                    ->getStateUsing(
                        fn($record) =>
                        $record->event?->registrations()->sum('attendees_count')
                    ),

                // ✅ Remaining seats (🔥)
                TextColumn::make('remaining_seats')
                    ->label('Seats Left')
                    ->badge()
                    ->color(fn($state) => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    })
                    ->getStateUsing(function ($record) {
                        $event = $record->event;

                        if (!$event) return 0;

                        $totalBooked = $event->registrations()->sum('attendees_count');

                        return max($event->capacity - $totalBooked, 0);
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'new' => 'New',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                        default => ucfirst($state),
                    })
                    ->color(fn($state) => match ($state) {
                        'new' => 'primary',
                        'confirmed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([])

            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
