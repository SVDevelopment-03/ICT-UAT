<?php

namespace App\Filament\Resources\News\Tables;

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
use App\Support\ApprovalHelper;

class NewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(50)
            ->columns([

                TextColumn::make('title.en')
                    ->label('News Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('approval.status')
                    ->label('Approval Status')
                    ->badge()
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

                // TextColumn::make('status')
                //     ->badge()
                //     ->colors([
                //         'warning' => 'draft',
                //         'success' => 'published At',
                //     ]),
                // TextColumn::make('published_at')
                //     ->label('Published At')
                //     ->default('Not Published Yet')
                //     ->formatStateUsing(
                //         fn($state) =>
                //         $state
                //             ? \Carbon\Carbon::parse($state)->format('d M Y')
                //             : '----'
                //     )
                //     ->sortable(),

                // TextColumn::make('published_at')
                //     ->label('Published At')
                //     ->formatStateUsing(
                //         fn($state) =>
                //         $state
                //             ? \Carbon\Carbon::parse($state)->format('d M Y')
                //             : 'Not Published Yet'
                //     )
                //     ->sortable(),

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
                //     ->default('Pending Approval')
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

                        $rule = ApprovalHelper::ruleFor('news');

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

                // TextColumn::make('approval.approver.name')
                //     ->label('Approved By')
                //     ->default('Pending Approval')
                //     ->color(fn($state) => $state ? null : 'gray')
                //     ->sortable()
                //     ->searchable(),

                // TextColumn::make('approval.approver.name')
                //     ->label('Approved By')
                //     ->placeholder('Pending Approval')
                //     ->color(fn($state) => ($state === 'Pending Approval' || blank($state)) ? '' : '')
                //     ->sortable()
                //     ->searchable(),



                // TextColumn::make('approval.approver.name')
                //     ->label('Approved By')
                //     ->formatStateUsing(fn($state) => $state ?: 'Pending Approval')
                //     ->color(fn($state) => $state ? 'success' : 'gray')
                //     ->sortable()
                //     ->searchable(),

                // TextColumn::make('approval.approver.name')
                //     ->label('Approved By')
                //     ->default('Pending Approval') // This handles the null state
                //     ->color(fn($state) => $state ? 'success' : 'gray')
                //     ->sortable()
                //     ->searchable(),

                TextColumn::make('category.name.en')
                    ->label('Category')
                    ->badge()
                    ->color('primary')
                    ->sortable(),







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
            ])

            ->recordActions([

                ActionsEditAction::make(),

                ActionsDeleteAction::make()
                    ->label("Archive Record"),

                ActionsRestoreAction::make()
                    ->after(function ($record) {

                        // Reset lifecycle
                        $record->status = 'draft';
                        $record->published_at = null;
                        $record->save();

                        // Reset approval if exists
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
