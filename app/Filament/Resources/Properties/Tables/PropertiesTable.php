<?php

namespace App\Filament\Resources\Properties\Tables;

use App\Filament\Imports\PropertyImporter;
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

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Mansoor\FilamentVersionable\Page\RevisionsAction;
use App\Support\ApprovalHelper;
use Filament\Actions\ImportAction;

class PropertiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(50)
            ->columns([

                TextColumn::make('name_en')
                    ->label("Property Name")
                    ->searchable(),

                // TextColumn::make('approval.status')
                //     ->label('Approval Status')
                //     ->badge()
                //     ->color(fn($state) => match ($state) {
                //         'approved' => 'success',
                //         'rejected' => 'danger',
                //         'pending'  => 'warning',
                //         'draft'    => 'gray',
                //         default    => 'gray',
                //     }),

                TextColumn::make('approval.status')
                    ->label('Approval Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state === 'draft' ? 'pending' : $state)
                    ->color(fn($state) => match ($state) {
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'pending', 'draft' => 'warning',
                        default => 'gray',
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

                        $rule = ApprovalHelper::ruleFor('property');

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


                TextColumn::make('name_ar')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('slug')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('category.name_en')
                    ->sortable(),

                TextColumn::make('type.name_en')
                    ->sortable(),

                TextColumn::make('location.name_en')
                    ->sortable(),

                TextColumn::make('manager.name_en')
                    ->sortable(),

                TextColumn::make('developer.name_en')
                    ->sortable(),

                // ImageColumn::make('featured_image')
                //     ->disk('public')
                //     ->alignCenter()
                //     ->width(100)
                //     ->circular(),

                TextColumn::make('three_d_url')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('brochure')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('map_url')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('meta_title_en')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('meta_title_ar')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('meta_keywords')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                TextColumn::make('total_units')
                    ->sortable(),

                TextColumn::make('towers')
                    ->sortable(),

                TextColumn::make('floors')
                    ->sortable(),

                // TextColumn::make('handover_date')
                //     ->date()
                //     ->sortable(),

                // IconColumn::make('is_featured')
                //     ->boolean(),

                // IconColumn::make('is_trending')
                //     ->boolean(),




                // TextColumn::make('updated_by')
                //     ->sortable(),

                // TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),

                // TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([

                TrashedFilter::make(),

                SelectFilter::make('category_id')
                    ->relationship('category', 'name_en')
                    ->label('Category')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('type_id')
                    ->relationship('type', 'name_en')
                    ->label('Property Type')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('location_id')
                    ->relationship('location', 'name_en')
                    ->label('Location')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('developer_id')
                    ->relationship('developer', 'name_en')
                    ->label('Developer')
                    ->searchable()
                    ->preload(),

                // SelectFilter::make('status')
                //     ->options([
                //         'draft' => 'Draft',
                //         'pending' => 'Pending',
                //         'published' => 'Published',
                //     ])
                //     ->label('Publish Status'),

                SelectFilter::make('approval_status')
                    ->label('Approval Status')
                    ->options([
                        'draft' => 'Draft',
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->query(function ($query, array $data) {

                        if (!$data['value']) {
                            return $query;
                        }

                        return $query->whereHas('approval', function ($q) use ($data) {
                            $q->where('status', $data['value']);
                        });
                    }),
                SelectFilter::make('submitted_by')
                    ->label('Submitted By')
                    ->options(
                        \App\Models\User::pluck('name', 'id')
                    )
                    ->searchable()
                    ->query(function ($query, array $data) {

                        if (!$data['value']) {
                            return $query;
                        }

                        return $query->whereHas('approval', function ($q) use ($data) {
                            $q->where('created_by', $data['value']);
                        });
                    }),

                SelectFilter::make('submitted_by')
                    ->label('Submitted By')
                    ->options(
                        \App\Models\User::pluck('name', 'id')
                    )
                    ->searchable()
                    ->query(function ($query, array $data) {

                        if (!$data['value']) {
                            return $query;
                        }

                        return $query->whereHas('approval', function ($q) use ($data) {
                            $q->where('created_by', $data['value']);
                        });
                    }),

            ])

            ->recordActions([

                ActionsEditAction::make(),
                RevisionsAction::make(),
                ActionsDeleteAction::make()
                    ->label("Archive Record"),

                ActionsRestoreAction::make()
                    ->after(function ($record) {

                        // Reset lifecycle
                        $record->status = 'draft';
                        $record->published_at = null;
                        $record->save();

                        // Reset approval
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


            ->headerActions([
                ImportAction::make()
                    ->label("Import Properties")
                    ->importer(PropertyImporter::class),
            ])



            ->toolbarActions([
                ActionsBulkActionGroup::make([

                    ActionsDeleteBulkAction::make(),

                    ActionsRestoreBulkAction::make(),

                    ActionsForceDeleteBulkAction::make(),

                ]),
            ]);
    }
}
