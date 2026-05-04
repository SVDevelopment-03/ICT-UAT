<?php

namespace App\Filament\Resources\News\Pages;

use App\Filament\Resources\News\NewsResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;

use App\Support\ApprovalHelper;
use App\Support\DelegationHelper;
use App\Models\ApprovalLog;
use App\Models\User;

use App\Notifications\ApprovalSubmittedNotification;
use App\Notifications\ApprovalReviewedNotification;
use App\Notifications\ApprovalCompletedAdminNotification;

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [

            /* ==========================================
             * SUBMIT FOR APPROVAL
             * ========================================== */
            Action::make('submitForApproval')
                ->label('Submit for Approval')
                ->color('warning')
                ->visible(
                    fn($record) =>
                    in_array($record->approval?->status, ['draft', 'rejected'])
                        && ApprovalHelper::userIsCreator('news')
                )
                ->action(function ($record) {

                    $approval = $record->approval ?? $record->approval()->create([
                        'module'     => 'news',
                        'created_by' => Auth::id(),
                        'status'     => 'draft',
                    ]);

                    $approval->update([
                        'status'       => 'pending',
                        'submitted_at' => now(),
                        'approved_by'  => null,
                        'approved_at'  => null,
                    ]);
                    $record->update([
                        'status' => 'pending',
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $approval->id,
                        'action'       => 'submitted',
                        'performed_by' => Auth::id(),
                    ]);

                    $rule = ApprovalHelper::ruleFor('news');

                    if ($rule) {

                        $approvers = User::role($rule->approver_role)->get();

                        $finalApprovers = collect();

                        foreach ($approvers as $approver) {
                            $finalApprovers->push(
                                DelegationHelper::getDelegatedApprover($approver, 'news')
                            );
                        }

                        $finalApprovers = $finalApprovers->unique('id');

                        foreach ($finalApprovers as $approver) {

                            // EMAIL (mail + database)
                            $approver->notify(
                                new ApprovalSubmittedNotification(
                                    'news',
                                    $record->id
                                )
                            );

                            // DASHBOARD
                            Notification::make('New News Submitted')
                                ->body(Auth::user()->name . " submitted news '{$record->title['en']}' for approval.")
                                ->actions([
                                    Action::make('view')
                                        ->label('Review News')
                                        ->url(route('filament.admin.resources.news.edit', $record))
                                        ->button(),
                                ])
                                ->sendToDatabase($approver);
                        }
                    }

                    // Confirmation to creator
                    Notification::make('Submitted for Approval')
                        ->success()
                        ->body('Your news has been submitted successfully.')
                        ->sendToDatabase(Auth::user());
                }),

            /* ==========================================
             * APPROVE
             * ========================================== */
            Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->visible(
                    fn($record) =>
                    $record->approval?->status === 'pending'
                        && ApprovalHelper::userIsApprover('news')
                )
                ->action(function ($record) {

                    if (! $record->approval) {
                        return;
                    }

                    $record->approval->update([
                        'status'      => 'approved',
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);

                    $record->update([
                        'status'       => 'published',
                        'published_at' => now(),
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $record->approval->id,
                        'action'       => 'approved',
                        'performed_by' => Auth::id(),
                    ]);

                    // EMAIL TO CREATOR
                    if ($record->creator) {
                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'news',
                                'approved',
                                $record->id
                            )
                        );
                        Notification::make('News Approved')
                            ->success()
                            ->body("Your news '{$record->title['en']}' has been approved.")
                            ->actions([
                                Action::make('view')
                                    ->label('View News')
                                    ->url(route('filament.admin.resources.news.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // EMAIL TO SUPER ADMINS
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'news',
                                'approved'
                            )
                        );
                    }
                }),

            /* ==========================================
             * REJECT
             * ========================================== */
            Action::make('reject')
                ->label('Reject')
                ->color('danger')
                ->schema([
                    Textarea::make('remarks')
                        ->required()
                        ->label('Rejection Reason'),
                ])
                ->visible(
                    fn($record) =>
                    $record->approval?->status === 'pending'
                        && ApprovalHelper::userIsApprover('news')
                )
                ->action(function ($record, array $data) {

                    if (! $record->approval) {
                        return;
                    }

                    $record->approval->update([
                        'status' => 'rejected',
                    ]);

                    $record->update([
                        'status'       => 'draft',
                        'published_at' => null,
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $record->approval->id,
                        'action'       => 'rejected',
                        'remarks'      => $data['remarks'],
                        'performed_by' => Auth::id(),
                    ]);

                    // EMAIL TO CREATOR
                    if ($record->creator) {
                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'news',
                                'rejected',
                                $record->id,
                                $data['remarks']
                            )
                        );

                        Notification::make('News Rejected')
                            ->danger()
                            ->body("Reason: {$data['remarks']}")
                            ->actions([
                                Action::make('edit')
                                    ->label('Edit News')
                                    ->url(route('filament.admin.resources.news.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // EMAIL TO SUPER ADMINS
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'news',
                                'rejected'
                            )
                        );
                    }
                }),

            DeleteAction::make()
                ->label('Archive News'),
        ];
    }

    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     if (in_array($this->record->approval?->status, ['pending', 'approved'])) {
    //         abort(403, 'This news cannot be edited.');
    //     }

    //     return $data;
    // }

    protected function afterSave(): void
    {

        $user = auth()->user();

        // ✅ SKIP for super_admin & approver
        if (
            $user->hasRole('super_admin') ||
            \App\Support\ApprovalHelper::userIsApprover('news') // change module if needed
        ) {
            return;
        }


        if ($this->record->approval?->status === 'approved') {

            if ($this->record->wasChanged()) {

                $approval = $this->record->approval;

                $approval->update([
                    'status'       => 'pending',
                    'submitted_at' => now(),
                    'approved_by'  => null,
                    'approved_at'  => null,
                ]);

                $this->record->update([
                    'status'       => 'draft',
                    'published_at' => null,
                ]);

                ApprovalLog::create([
                    'approval_id'  => $approval->id,
                    'action'       => 'resubmitted_after_edit',
                    'performed_by' => Auth::id(),
                ]);

                $this->sendReapprovalNotifications();

                Notification::make()
                    ->title('News Updated')
                    ->body('Changes made. Sent again for approval.')
                    ->warning()
                    ->send();
            }
        }
    }

    // protected function sendReapprovalNotifications(): void
    // {
    //     $rule = ApprovalHelper::ruleFor('news');

    //     if (! $rule) return;

    //     $approvers = User::role($rule->approver_role)->get();

    //     $finalApprovers = collect();

    //     foreach ($approvers as $approver) {

    //         $delegatedUser = DelegationHelper::getDelegatedApprover(
    //             $approver,
    //             'news'
    //         );

    //         $finalApprovers->push($delegatedUser);
    //     }

    //     $finalApprovers = $finalApprovers->unique('id');

    //     foreach ($finalApprovers as $approver) {

    //         $approver->notify(
    //             new ApprovalSubmittedNotification(
    //                 'news',
    //                 $this->record->id
    //             )
    //         );
    //     }
    // }


    protected function sendReapprovalNotifications(): void
    {
        $rule = ApprovalHelper::ruleFor('news');

        if (! $rule) return;

        $approvers = User::role($rule->approver_role)->get();

        $finalApprovers = collect();

        foreach ($approvers as $approver) {

            $delegatedUser = DelegationHelper::getDelegatedApprover(
                $approver,
                'news'
            );

            $finalApprovers->push($delegatedUser);
        }

        $finalApprovers = $finalApprovers->unique('id');

        foreach ($finalApprovers as $approver) {

            // ✅ EMAIL (existing)
            $approver->notify(
                new ApprovalSubmittedNotification(
                    'news',
                    $this->record->id
                )
            );

            // ✅ DASHBOARD NOTIFICATION (NEW 🔥)
            Notification::make('News Re-Submitted')
                ->body(Auth::user()->name . " updated and re-submitted news '{$this->record->title['en']}' for approval.")
                ->warning()
                ->actions([
                    \Filament\Actions\Action::make('view')
                        ->label('Review News')
                        ->url(route('filament.admin.resources.news.edit', $this->record))
                        ->button(),
                ])
                ->sendToDatabase($approver);
        }
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Save News Article');
    }
}
