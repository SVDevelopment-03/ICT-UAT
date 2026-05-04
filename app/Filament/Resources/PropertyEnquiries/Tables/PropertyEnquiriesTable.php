<?php

namespace App\Filament\Resources\PropertyEnquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PropertyEnquiriesTable
{
    public static function configure(Table $table): Table
    {

        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([



                // TextColumn::make('id')

                //     ->label("ID"),

                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->label("Submission Date")
                    ->sortable(),
                TextColumn::make('property.name')
                    ->label('Property Enquired')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('requester_name')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('phone')
                    ->searchable(),

                // Enquiry Type Badge
                TextColumn::make('enquiry_type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Leasing' => 'info',
                        'Sales' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                // // Priority Badge
                // TextColumn::make('priority')
                //     ->badge()
                //     ->color(fn(string $state): string => match ($state) {
                //         'High' => 'danger',
                //         'Medium' => 'warning',
                //         'Low' => 'gray',
                //         default => 'gray',
                //     })
                //     ->sortable(),

                // TextColumn::make('assignee.name')
                //     ->label('Assigned To')
                //     ->sortable()
                //     ->placeholder('Unassigned'),


                // Status Badge
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'New' => 'info',
                        'In Progress' => 'warning',
                        'Closed' => 'success',
                        'Rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),


                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->label("Submission Date")
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'New' => 'New',
                        'In Progress' => 'In Progress',
                        'Closed' => 'Closed',
                        'Rejected' => 'Rejected',
                    ]),



                // SelectFilter::make('priority')
                //     ->options([
                //         'High' => 'High',
                //         'Medium' => 'Medium',
                //         'Low' => 'Low',
                //     ]),
                SelectFilter::make('property_id')
                    ->label('Property')
                    ->relationship('property', 'name_en')
                    ->searchable()
                    ->preload(),


                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when(
                                $data['from'],
                                fn($query) => $query->whereDate('created_at', '>=', $data['from'])
                            )
                            ->when(
                                $data['until'],
                                fn($query) => $query->whereDate('created_at', '<=', $data['until'])
                            );
                    }),

            ])

            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
