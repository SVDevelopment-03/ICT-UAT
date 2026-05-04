<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup as ActionsBulkActionGroup;
use Filament\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Actions\DeleteBulkAction as ActionsDeleteBulkAction;
use Filament\Actions\EditAction as ActionsEditAction;
use Filament\Actions\ForceDeleteAction as ActionsForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction as ActionsForceDeleteBulkAction;
use Filament\Actions\RestoreAction as ActionsRestoreAction;
use Filament\Actions\RestoreBulkAction as ActionsRestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Filament\Tables\Actions\ForceDeleteBulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Support\ApprovalHelper;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultPaginationPageOption(50)
            ->defaultSort('created_at', 'desc')
            ->columns([

                TextColumn::make('title.en')
                    ->searchable(),

                TextColumn::make('approval.status')
                    ->label('Approval Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state === 'draft' ? 'pending' : $state)
                    ->color(fn($state) => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'pending'  => 'warning',
                        'draft'    => 'gray',
                        default    => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('Publication Status')
                    ->badge(),

                TextColumn::make('published_at')
                    ->label('Published At')
                    ->date('d M Y')           // Formats the date safely if it exists
                    ->placeholder('Not Published Yet') // Shows this if the value is NULL
                    ->color(fn($state) => $state ? '' : '')
                    ->sortable(),

                TextColumn::make('creator.name')
                    ->label('Created By')
                    ->sortable()
                    ->searchable(),

                // TextColumn::make('approval.approver.name')
                //     ->label('Approved By')
                //     ->placeholder('Pending Approval')
                //     ->sortable()
                //     ->searchable(),

                TextColumn::make('approval_flow')
                    ->label('Approved By')
                    ->html()
                    ->getStateUsing(function ($record) {

                        $approval = $record->approval;

                        if (!$approval) {
                            return 'No Approval';
                        }

                        if ($approval->status === 'approved' && $approval->approver) {
                            $name = $approval->approver->name;
                            $role = $approval->approver->roles->first()?->name ?? '—';

                            return "<strong>{$name}</strong>/<span class='text-xs text-gray-500'>{$role}</span>";
                        }

                        if ($approval->status === 'rejected') {
                            return 'Rejected';
                        }

                        if ($approval->status === 'pending' && $approval->currentApprover) {
                            $name = $approval->currentApprover->name;
                            $role = $approval->currentApprover->roles->first()?->name ?? '—';

                            return "<strong>{$name}</strong>/<span class='text-xs text-gray-500'>{$role}</span>";
                        }

                        $rule = ApprovalHelper::ruleFor('event');

                        if ($rule) {

                            $user = \App\Models\User::whereHas('roles', function ($q) use ($rule) {
                                $q->where('name', $rule->approver_role);
                            })->first();

                            if ($user) {
                                $name = $user->name;
                                $role = $user->roles->first()?->name ?? '—';

                                return "<strong>{$name}</strong>/<span class='text-xs text-gray-500'>{$role}</span>";
                            }
                        }

                        return 'Pending';
                    })
                    ->badge()
                    ->color(fn($record) => match ($record->approval?->status) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),


                ImageColumn::make('featured_image')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('event_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('start_time')
                    ->time()
                    ->sortable(),

                TextColumn::make('end_time')
                    ->time()
                    ->sortable(),

                TextColumn::make('capacity')
                    ->sortable(),

                // TextColumn::make('event_status')
                //     ->badge(),

                TextColumn::make('event_state')
                    ->label('Event Status')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'upcoming' => 'info',
                        'ongoing' => 'success',
                        'closed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                // IconColumn::make('is_active')
                //     ->boolean(),

                TextColumn::make('registrations_count')
                    ->label('Attendance')
                    ->counts('registrations')
                    ->badge()
                    ->color('success'),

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
                TrashedFilter::make(),
                SelectFilter::make('status')
                    ->label('Publish Status')
                    ->options([
                        'draft'     => 'Draft',
                        'pending'   => 'Pending Approval',
                        'published' => 'Published',
                    ]),

                SelectFilter::make('event_type_id')
                    ->label('Event Type')
                    ->relationship(
                        name: 'type',
                        titleAttribute: 'name->en'
                    )
                    ->searchable()
                    ->preload(),

                Filter::make('event_date')
                    ->form([
                        DatePicker::make('from'),
                        DatePicker::make('until'),
                    ])
                    ->query(function (Builder $query, array $data) {

                        return $query
                            ->when(
                                $data['from'],
                                fn($q) => $q->whereDate('event_date', '>=', $data['from'])
                            )
                            ->when(
                                $data['until'],
                                fn($q) => $q->whereDate('event_date', '<=', $data['until'])
                            );
                    }),

                SelectFilter::make('is_active')
                    ->label('Active Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),

                SelectFilter::make('event_state')
                    ->label('Event State')
                    ->options([
                        'upcoming'  => 'Upcoming',
                        'ongoing'   => 'Ongoing',
                        'completed' => 'Completed',
                    ])
                    ->query(function (Builder $query, array $data) {

                        return match ($data['value'] ?? null) {

                            'upcoming' =>
                            $query->whereDate('event_date', '>', now()),

                            'ongoing' =>
                            $query
                                ->whereDate('event_date', today())
                                ->whereTime('start_time', '<=', now())
                                ->whereTime('end_time', '>=', now()),

                            'completed' =>
                            $query->whereDate('event_date', '<', now()),

                            default => $query
                        };
                    }),

                // SelectFilter::make('approval_status')
                //     ->label('Approval Status')
                //     ->options([
                //         'pending'  => 'Pending',
                //         'approved' => 'Approved',
                //         'rejected' => 'Rejected',
                //     ])
                //     ->query(function (Builder $query, array $data) {

                //         return $query->whereHas(
                //             'approval',
                //             fn($q) => $q->where('status', $data['value'])
                //         );
                //     }),

                SelectFilter::make('approval_status')
                    ->label('Approval Status')
                    ->options([
                        'pending'  => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->query(function (Builder $query, array $data) {

                        if (blank($data['value'])) {
                            return $query;
                        }

                        return $query->whereHas('approval', function ($q) use ($data) {
                            $q->where('status', $data['value']);
                        });
                    }),
            ])

            ->recordActions([

                ActionsEditAction::make(),

                ActionsDeleteAction::make()
                    ->label("Archive Record")
                    ->before(function ($record) {

                        if ($record->registrations()->count() > 0) {

                            Notification::make()
                                ->title('Cannot Delete Event')
                                ->body('This event has registrations.')
                                ->danger()
                                ->send();

                            return false;
                        }
                    }),

                ActionsRestoreAction::make()
                    ->after(function ($record) {

                        $record->status = 'pending';
                        $record->published_at = null;
                        $record->save();

                        $record->approval()?->update([
                            'status' => 'pending',
                            'approved_by' => null,
                            'approved_at' => null,
                        ]);
                    }),

                ActionsForceDeleteAction::make(),

            ])

            ->recordActionsPosition(Tables\Enums\RecordActionsPosition::AfterColumns)
            ->recordActionsColumnLabel('Actions')

            ->toolbarActions([
                ActionsBulkActionGroup::make([

                    ActionsDeleteBulkAction::make(),

                    ActionsRestoreBulkAction::make(),

                    ActionsForceDeleteBulkAction::make(),

                ]),
            ]);
    }
}
