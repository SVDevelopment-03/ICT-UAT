<?php

namespace App\Filament\Resources\Careers\Tables;

use Filament\Actions\BulkActionGroup as ActionsBulkActionGroup;
use Filament\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Actions\DeleteBulkAction as ActionsDeleteBulkAction;
use Filament\Actions\EditAction as ActionsEditAction;
use Filament\Actions\ForceDeleteAction as ActionsForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction as ActionsForceDeleteBulkAction;
use Filament\Actions\RestoreAction as ActionsRestoreAction;
use Filament\Actions\RestoreBulkAction as ActionsRestoreBulkAction;
use Filament\Tables;
use Filament\Tables\Table;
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
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Support\ApprovalHelper;

class CareersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                TextColumn::make('title.en')
                    ->sortable(),


                TextColumn::make('approval.status')
                    ->label('Approval Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'draft' => 'pending',
                        default => ucfirst($state),
                    })
                    ->color(fn($state) => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'pending'  => 'warning',
                        'draft'    => 'warning',
                        default    => 'gray',
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'active',
                        'warning' => 'draft',
                        'danger'  => 'closed',
                    ])
                    ->label('Publication Status'),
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

                        $rule = ApprovalHelper::ruleFor('career');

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

                TextColumn::make('experience')
                    ->searchable(),



                TextColumn::make('department.name')
                    ->label('Department')
                    ->getStateUsing(fn($record) => $record->department?->name['en'] ?? '-')
                    ->sortable(),

                TextColumn::make('location.name')
                    ->label('Location')
                    ->getStateUsing(fn($record) => $record->location?->name['en'] ?? '-')
                    ->sortable(),

                TextColumn::make('type.name')
                    ->label('Job Type')
                    ->getStateUsing(fn($record) => $record->type?->name['en'] ?? '-')
                    ->sortable(),

                TextColumn::make('applications_count')
                    ->label('Applications')
                    ->counts('applications')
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
                    ->options([
                        'active' => 'Active',
                        'closed' => 'Closed',
                        'draft'  => 'Draft',
                    ]),
                SelectFilter::make('job_department_id')
                    ->label('Department')
                    ->relationship(
                        name: 'department',
                        titleAttribute: 'name->en'
                    )
                    ->searchable()
                    ->preload(),

                SelectFilter::make('job_location_id')
                    ->label('Location')
                    ->relationship(
                        name: 'location',
                        titleAttribute: 'name->en'
                    )
                    ->searchable()
                    ->preload(),
                SelectFilter::make('job_type_id')
                    ->label('Employment Type')
                    ->relationship(
                        name: 'type',
                        titleAttribute: 'name->en'
                    )
                    ->searchable()
                    ->preload(),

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
            ])

            ->recordActions([

                ActionsEditAction::make(),

                ActionsDeleteAction::make()
                    ->label("Archive Record")
                    ->before(function ($record) {

                        if ($record->applications()->count() > 0) {

                            Notification::make()
                                ->title('Cannot Delete Job')
                                ->body('Candidates already applied for this job.')
                                ->danger()
                                ->send();

                            return false;
                        }
                    }),

                ActionsRestoreAction::make()
                    ->after(function ($record) {

                        $record->status = 'draft';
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
