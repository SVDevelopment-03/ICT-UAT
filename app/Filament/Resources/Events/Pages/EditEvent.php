<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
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

class EditEvent extends EditRecord
{
    protected static string $resource = EventResource::class;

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
                        && ApprovalHelper::userCanSubmit('event')
                )
                ->action(function ($record) {

                    $approval = $record->approval ?? $record->approval()->create([
                        'module'     => 'event',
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

                    $rule = ApprovalHelper::ruleFor('event');

                    if ($rule) {

                        $approvers = User::role($rule->approver_role)->get();

                        $finalApprovers = collect();

                        foreach ($approvers as $approver) {
                            $finalApprovers->push(
                                DelegationHelper::getDelegatedApprover($approver, 'event')
                            );
                        }

                        $finalApprovers = $finalApprovers->unique('id');

                        foreach ($finalApprovers as $approver) {

                            // EMAIL
                            $approver->notify(
                                new ApprovalSubmittedNotification(
                                    'event',
                                    $record->id
                                )
                            );

                            // DASHBOARD
                            Notification::make('New Event Submitted')
                                ->body(Auth::user()->name . " submitted event '{$record->title['en']}'.")
                                ->actions([
                                    Action::make('view')
                                        ->label('Review Event')
                                        ->url(route('filament.admin.resources.events.edit', $record))
                                        ->button(),
                                ])
                                ->sendToDatabase($approver);
                        }
                    }

                    // Confirmation to submitter
                    Notification::make('Submitted for Approval')
                        ->success()
                        ->body('Your event has been submitted successfully.')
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
                        && ApprovalHelper::userIsApprover('event')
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

                    if ($record->creator) {

                        // EMAIL
                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'event',
                                'approved',
                                $record->id
                            )
                        );

                        // DASHBOARD
                        Notification::make('Event Approved')
                            ->success()
                            ->body("Your event '{$record->title['en']}' has been approved.")
                            ->actions([
                                Action::make('view')
                                    ->label('View Event')
                                    ->url(route('filament.admin.resources.events.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // SUPER ADMIN EMAIL
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'event',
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
                        && ApprovalHelper::userIsApprover('event')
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

                    if ($record->creator) {

                        // EMAIL
                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'event',
                                'rejected',
                                $record->id,
                                $data['remarks']
                            )
                        );

                        // DASHBOARD
                        Notification::make('Event Rejected')
                            ->danger()
                            ->body("Reason: {$data['remarks']}")
                            ->actions([
                                Action::make('edit')
                                    ->label('Edit Event')
                                    ->url(route('filament.admin.resources.events.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // SUPER ADMIN EMAIL
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'event',
                                'rejected'
                            )
                        );
                    }
                }),

            DeleteAction::make()
                ->label('Archive Event'),
        ];
    }

    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     if (in_array($this->record->approval?->status, ['pending', 'approved'])) {
    //         abort(403, 'This event cannot be edited.');
    //     }

    //     return $data;
    // }

    protected function afterSave(): void
    {

        $user = auth()->user();

        // ✅ SKIP for super_admin & approver
        if (
            $user->hasRole('super_admin') ||
            \App\Support\ApprovalHelper::userIsApprover('event') // change module if needed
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
                    ->title('Event Updated')
                    ->body('Changes made. Sent again for approval.')
                    ->warning()
                    ->send();
            }
        }
    }

    // protected function sendReapprovalNotifications(): void
    // {
    //     $rule = ApprovalHelper::ruleFor('event');

    //     if (! $rule) return;

    //     $approvers = User::role($rule->approver_role)->get();

    //     $finalApprovers = collect();

    //     foreach ($approvers as $approver) {

    //         $delegatedUser = DelegationHelper::getDelegatedApprover(
    //             $approver,
    //             'event'
    //         );

    //         $finalApprovers->push($delegatedUser);
    //     }

    //     $finalApprovers = $finalApprovers->unique('id');

    //     foreach ($finalApprovers as $approver) {

    //         $approver->notify(
    //             new ApprovalSubmittedNotification(
    //                 'event',
    //                 $this->record->id
    //             )
    //         );
    //     }
    // }

    protected function sendReapprovalNotifications(): void
    {
        $rule = ApprovalHelper::ruleFor('event');

        if (! $rule) return;

        $approvers = User::role($rule->approver_role)->get();

        $finalApprovers = collect();

        foreach ($approvers as $approver) {

            $delegatedUser = DelegationHelper::getDelegatedApprover(
                $approver,
                'event'
            );

            $finalApprovers->push($delegatedUser);
        }

        $finalApprovers = $finalApprovers->unique('id');

        foreach ($finalApprovers as $approver) {

            // ✅ EMAIL
            $approver->notify(
                new ApprovalSubmittedNotification(
                    'event',
                    $this->record->id
                )
            );

            // ✅ DASHBOARD (NEW 🔥)
            Notification::make('Event Re-Submitted')
                ->body(Auth::user()->name . " updated and re-submitted event '{$this->record->title['en']}' for approval.")
                ->warning()
                ->actions([
                    Action::make('view')
                        ->label('Review Event')
                        ->url(route('filament.admin.resources.events.edit', $this->record))
                        ->button(),
                ])
                ->sendToDatabase($approver);
        }
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Save Event');
    }
}
