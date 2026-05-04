<?php

namespace App\Filament\Resources\ApprovalLogs\Tables;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ApprovalLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('approval.approvable_type')
                    ->label('Module')
                    ->formatStateUsing(fn($state) => class_basename($state))
                    ->searchable(),

                TextColumn::make('approval.approvable_id')
                    ->label('Record ID'),

                TextColumn::make('action')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'submitted' => 'warning',
                        'approved'  => 'success',
                        'rejected'  => 'danger',
                        default     => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('performer.name')
                    ->label('Performed By')
                    ->searchable(),

                TextColumn::make('remarks')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->searchable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->filters([

                SelectFilter::make('action')
                    ->label('Action')
                    ->options([
                        'submitted' => 'Submitted',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),

                Filter::make('today')
                    ->label('Today')
                    ->query(
                        fn(Builder $query) =>
                        $query->whereDate('created_at', now())
                    ),

                Filter::make('this_week')
                    ->label('This Week')
                    ->query(
                        fn(Builder $query) =>
                        $query->whereBetween('created_at', [
                            now()->startOfWeek(),
                            now()->endOfWeek()
                        ])
                    ),

            ])
            ->recordUrl(null)
            ->defaultSort('created_at', 'desc');
    }
}
