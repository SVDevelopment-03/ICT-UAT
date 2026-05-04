<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use App\Support\DelegationHelper;
use App\Support\ApprovalHelper;
use App\Models\ApprovalLog;
use App\Models\Delegation;
use App\Models\User;

use App\Notifications\ApprovalSubmittedNotification;
use App\Notifications\ApprovalReviewedNotification;
use App\Notifications\ApprovalCompletedAdminNotification;

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Mansoor\FilamentVersionable\Page\RevisionsAction;

class EditProperty extends EditRecord
{
    protected static string $resource = PropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [

            /* =====================================================
             * SUBMIT FOR APPROVAL
             * ===================================================== */
            /* =====================================================
 * SUBMIT FOR APPROVAL (CREATOR → APPROVER / DELEGATED)
 * ===================================================== */
            Action::make('submitForApproval')
                ->label('Submit for Approval')
                ->color('warning')
                ->icon('heroicon-o-paper-airplane')
                ->visible(
                    fn($record) =>
                    in_array($record->approval?->status, ['draft', 'rejected'])
                        && ApprovalHelper::userIsCreator('property')
                )
                ->action(function ($record) {

                    $approval = $record->approval ?? $record->approval()->create([
                        'module'     => 'property',
                        'created_by' => Auth::id(),
                        'status'     => 'pending',
                    ]);

                    $approval->update([
                        'status'       => 'pending',
                        'submitted_at' => now(),
                        'approved_by'  => null,
                        'approved_at'  => null,
                    ]);

                    ApprovalLog::create([
                        'approval_id'  => $approval->id,
                        'action'       => 'submitted',
                        'performed_by' => Auth::id(),
                    ]);

                    $rule = ApprovalHelper::ruleFor('property');

                    if ($rule) {

                        $approvers = User::role($rule->approver_role)->get();

                        $finalApprovers = collect();

                        foreach ($approvers as $approver) {

                            $delegatedUser = DelegationHelper::getDelegatedApprover(
                                $approver,
                                'property'
                            );

                            $finalApprovers->push($delegatedUser);
                        }

                        // Remove duplicates
                        $finalApprovers = $finalApprovers->unique('id');

                        foreach ($finalApprovers as $finalApprover) {

                            // EMAIL
                            $finalApprover->notify(
                                new ApprovalSubmittedNotification(
                                    'property',
                                    $record->id
                                )
                            );

                            $userName = Auth::user()->name;

                            // DASHBOARD NOTIFICATION
                            Notification::make("New Property Submitted")
                                ->body("{$userName} submitted property '{$record->name_en}' for approval.")
                                ->actions([
                                    Action::make('view')
                                        ->label('Review Property')
                                        ->url(route('filament.admin.resources.properties.edit', $record))
                                        ->button(),
                                ])
                                ->sendToDatabase($finalApprover);
                        }
                    }

                    // DASHBOARD NOTIFICATION (Submitter Confirmation)
                    Notification::make("Submitted for Approval")
                        ->body("Your property '{$record->name_en}' has been submitted successfully.")
                        ->success()
                        ->sendToDatabase(Auth::user());
                }),

            /* =====================================================
             * APPROVE
             * ===================================================== */
            Action::make('approve')
                ->label('Approve')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible(
                    fn($record) =>
                    $record->approval?->status === 'pending'
                        && ApprovalHelper::userIsApprover('property')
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

                    // ApprovalLog::create([
                    //     'approval_id'  => $record->approval->id,
                    //     'action'       => 'approved',
                    //     'performed_by' => Auth::id(),
                    // ]);

                    $delegation = Delegation::where('to_user_id', Auth::id())
                        ->where('is_active', true)
                        ->whereDate('start_date', '<=', now())
                        ->whereDate('end_date', '>=', now())
                        ->first();

                    ApprovalLog::create([
                        'approval_id'  => $record->approval->id,
                        'action'       => 'approved',
                        'remarks'      => $delegation
                            ? 'Approved via delegation from User ID: ' . $delegation->from_user_id
                            : null,
                        'performed_by' => Auth::id(),
                    ]);

                    if ($record->creator) {

                        // EMAIL
                        $record->creator->notify(
                            new ApprovalReviewedNotification(
                                'property',
                                'approved',
                                $record->id
                            )
                        );

                        $approverName = Auth::user()->name;
                        // DASHBOARD NOTIFICATION (Creator)
                        Notification::make("Property Approved")
                            ->body("{$approverName} approved your property '{$record->name_en}'.")
                            ->success()
                            ->actions([
                                Action::make('view')
                                    ->label('View Property')
                                    ->url(route('filament.admin.resources.properties.edit', $record))
                                    ->button(),
                            ])
                            ->sendToDatabase($record->creator);
                    }

                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'property',
                                'approved'
                            )
                        );
                    }
                }),

            /* =====================================================
             * REJECT
             * ===================================================== */
            Action::make('reject')
                ->label('Reject')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->schema([   // ✅ Filament 4 correct
                    Textarea::make('remarks')
                        ->required()
                        ->label('Rejection Reason'),
                ])
                ->visible(
                    fn($record) =>
                    $record->approval?->status === 'pending'
                        && ApprovalHelper::userIsApprover('property')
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
                                'property',
                                'rejected',
                                $record->id,
                                $data['remarks']
                            )
                        );

                        // DASHBOARD NOTIFICATION
                        Notification::make("Property Rejected")
                            ->body("Reason: {$data['remarks']}")
                            ->danger()
                            ->sendToDatabase($record->creator);
                    }

                    $admins = User::role('super_admin')->get();

                    foreach ($admins as $admin) {
                        $admin->notify(
                            new ApprovalCompletedAdminNotification(
                                'property',
                                'rejected'
                            )
                        );
                    }
                }),


            RevisionsAction::make(),
            DeleteAction::make()
                ->label('Archive Record')
                ->modalHeading('Archive Record')
        ];
    }

    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     if (in_array($this->record->approval?->status, ['pending', 'approved'])) {
    //         abort(403, 'This property cannot be edited.');
    //     }

    //     return $data;
    // }

    protected function afterSave(): void
    {


        $user = auth()->user();

        // ✅ SKIP for super_admin & approver
        if (
            $user->hasRole('super_admin') ||
            \App\Support\ApprovalHelper::userIsApprover('property') // change module if needed
        ) {
            return;
        }


        if ($this->record->approval?->status === 'approved') {

            // Check if any actual DB fields were changed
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

                \App\Models\ApprovalLog::create([
                    'approval_id'  => $approval->id,
                    'action'       => 'resubmitted_after_edit',
                    'performed_by' => Auth::id(),
                ]);

                $this->sendReapprovalNotifications();

                Notification::make()
                    ->title('Property Updated')
                    ->body('Changes made. Sent again for approval.')
                    ->warning()
                    ->send();
            }
        }
    }

    // protected function sendReapprovalNotifications(): void
    // {
    //     $rule = ApprovalHelper::ruleFor('property');

    //     if (! $rule) return;

    //     $approvers = User::role($rule->approver_role)->get();

    //     foreach ($approvers as $approver) {

    //         $delegatedUser = DelegationHelper::getDelegatedApprover(
    //             $approver,
    //             'property'
    //         );

    //         $delegatedUser->notify(
    //             new ApprovalSubmittedNotification(
    //                 'property',
    //                 $this->record->id
    //             )
    //         );
    //     }
    // }

    protected function sendReapprovalNotifications(): void
    {
        $rule = ApprovalHelper::ruleFor('property');

        if (! $rule) return;

        $approvers = User::role($rule->approver_role)->get();

        $finalApprovers = collect();

        foreach ($approvers as $approver) {
            $delegatedUser = DelegationHelper::getDelegatedApprover(
                $approver,
                'property'
            );

            $finalApprovers->push($delegatedUser);
        }

        $finalApprovers = $finalApprovers->unique('id');

        foreach ($finalApprovers as $approver) {

            // ✅ EMAIL
            $approver->notify(
                new ApprovalSubmittedNotification(
                    'property',
                    $this->record->id
                )
            );

            // ✅ DASHBOARD (NEW 🔥)
            Notification::make('Property Re-Submitted')
                ->body(Auth::user()->name . " updated and re-submitted property '{$this->record->name_en}' for approval.")
                ->warning()
                ->actions([
                    Action::make('view')
                        ->label('Review Property')
                        ->url(route('filament.admin.resources.properties.edit', $this->record))
                        ->button(),
                ])
                ->sendToDatabase($approver);
        }
    }


    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Save Record');
    }
}
