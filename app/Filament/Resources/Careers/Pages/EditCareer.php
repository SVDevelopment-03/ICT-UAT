<?php

namespace App\Filament\Resources\Careers\Pages;

use App\Filament\Resources\Careers\CareerResource;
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
use Filament\Notifications\Actions\Action as NotificationAction;

use Illuminate\Support\Facades\Auth;

class EditCareer extends EditRecord
{
    protected static string $resource = CareerResource::class;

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
                        && ApprovalHelper::userIsCreator('career')
                )
                ->action(function ($record) {

                    $approval = $record->approval ?? $record->approval()->create([
                        'module'     => 'career',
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
                        'approval_status' => 'pending',
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $approval->id,
                        'action'       => 'submitted',
                        'performed_by' => Auth::id(),
                    ]);

                    $rule = ApprovalHelper::ruleFor('career');

                    if ($rule) {

                        $approvers = User::role($rule->approver_role)->get();
                        $finalApprovers = collect();

                        foreach ($approvers as $approver) {
                            $finalApprovers->push(
                                DelegationHelper::getDelegatedApprover($approver, 'career')
                            );
                        }

                        $finalApprovers = $finalApprovers->unique('id');

                        foreach ($finalApprovers as $approver) {

                            // EMAIL
                            $approver->notify(
                                new ApprovalSubmittedNotification('career', $record->id)
                            );

                            // DASHBOARD NOTIFICATION
                            Notification::make('New Career Submitted')
                                ->body(Auth::user()->name . " submitted career '{$record->title['en']}'.")
                                ->actions([
                                    Action::make('view')
                                        ->label('View Career')
                                        ->url(route('filament.admin.resources.careers.edit', $record))
                                        ->button(),
                                ])
                                ->sendToDatabase($approver);
                        }
                    }

                    // Notify submitter
                    Notification::make('Submitted for Approval')
                        ->success()
                        ->body('Your career has been submitted successfully.')
                        ->actions([
                            Action::make('view')
                                ->label('View Career')
                                ->url(route('filament.admin.resources.careers.edit', $record))
                                ->button(),
                        ])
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
                        && ApprovalHelper::userIsApprover('career')
                )
                ->action(function ($record) {

                    $record->approval->update([
                        'status'      => 'approved',
                        'approved_by' => Auth::id(),
                        'approved_at' => now(),
                    ]);

                    $record->update([
                        'approval_status' => 'approved',
                        'published_at'    => now(),
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $record->approval->id,
                        'action'       => 'approved',
                        'performed_by' => Auth::id(),
                    ]);

                    if ($record->creator) {

                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'career',
                                'approved',
                                $record->id
                            )
                        );

                        Notification::make('Career Approved')
                            ->success()
                            ->body("Your career '{$record->title['en']}' has been approved.")
                            ->actions([
                                Action::make('view')
                                    ->label('View Career')
                                    ->url(route('filament.admin.resources.careers.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // Notify Super Admins
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'career',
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
                        && ApprovalHelper::userIsApprover('career')
                )
                ->action(function ($record, array $data) {

                    $record->approval->update([
                        'status' => 'rejected',
                    ]);

                    $record->update([
                        'approval_status' => 'rejected',
                        'published_at'    => null,
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $record->approval->id,
                        'action'       => 'rejected',
                        'remarks'      => $data['remarks'],
                        'performed_by' => Auth::id(),
                    ]);

                    if ($record->creator) {

                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'career',
                                'rejected',
                                $record->id,
                                $data['remarks']
                            )
                        );

                        Notification::make('Career Rejected')
                            ->danger()
                            ->body("Reason: {$data['remarks']}")
                            ->actions([
                                Action::make('edit')
                                    ->label('Edit Career')
                                    ->url(route('filament.admin.resources.careers.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    // Notify Super Admins
                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'career',
                                'rejected'
                            )
                        );
                    }
                }),

            DeleteAction::make()
                ->label("Archive Job"),
        ];
    }

    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     if (in_array($this->record->approval?->status, ['pending', 'approved'])) {
    //         abort(403, 'This career cannot be edited while pending or approved.');
    //     }

    //     return $data;
    // }

    protected function afterSave(): void
    {


        $user = auth()->user();

        // ✅ SKIP for super_admin & approver
        if (
            $user->hasRole('super_admin') ||
            \App\Support\ApprovalHelper::userIsApprover('career') // change module if needed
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
                    'approval_status' => 'pending',
                    'published_at'    => null,
                ]);

                ApprovalLog::create([
                    'approval_id'  => $approval->id,
                    'action'       => 'resubmitted_after_edit',
                    'performed_by' => Auth::id(),
                ]);

                $this->sendReapprovalNotifications();

                Notification::make()
                    ->title('Career Updated')
                    ->body('Changes made. Sent again for approval.')
                    ->warning()
                    ->send();
            }
        }
    }

    // protected function sendReapprovalNotifications(): void
    // {
    //     $rule = ApprovalHelper::ruleFor('career');

    //     if (! $rule) return;

    //     $approvers = User::role($rule->approver_role)->get();

    //     $finalApprovers = collect();

    //     foreach ($approvers as $approver) {

    //         $delegatedUser = DelegationHelper::getDelegatedApprover(
    //             $approver,
    //             'career'
    //         );

    //         $finalApprovers->push($delegatedUser);
    //     }

    //     $finalApprovers = $finalApprovers->unique('id');

    //     foreach ($finalApprovers as $approver) {

    //         $approver->notify(
    //             new ApprovalSubmittedNotification(
    //                 'career',
    //                 $this->record->id
    //             )
    //         );
    //     }
    // }

    protected function sendReapprovalNotifications(): void
    {
        $rule = ApprovalHelper::ruleFor('career');

        if (! $rule) return;

        $approvers = User::role($rule->approver_role)->get();

        $finalApprovers = collect();

        foreach ($approvers as $approver) {

            $delegatedUser = DelegationHelper::getDelegatedApprover(
                $approver,
                'career'
            );

            $finalApprovers->push($delegatedUser);
        }

        $finalApprovers = $finalApprovers->unique('id');

        foreach ($finalApprovers as $approver) {

            // ✅ EMAIL
            $approver->notify(
                new ApprovalSubmittedNotification(
                    'career',
                    $this->record->id
                )
            );

            // ✅ DASHBOARD (NEW 🔥)
            Notification::make('Career Re-Submitted')
                ->body(Auth::user()->name . " updated and re-submitted career '{$this->record->title['en']}' for approval.")
                ->warning()
                ->actions([
                    Action::make('view')
                        ->label('Review Career')
                        ->url(route('filament.admin.resources.careers.edit', $this->record))
                        ->button(),
                ])
                ->sendToDatabase($approver);
        }
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Save Job Posting');
    }
}
