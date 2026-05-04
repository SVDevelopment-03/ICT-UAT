<?php

namespace App\Filament\Resources\Delegations\Pages;

use App\Filament\Resources\Delegations\DelegationResource;
use App\Models\User;
use App\Notifications\DelegationActivatedNotification;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDelegation extends CreateRecord
{
    protected static string $resource = DelegationResource::class;

    // protected function afterCreate(): void
    // {
    //     if ($this->record->is_active) {

    //         $toUser = \App\Models\User::find($this->record->to_user_id);

    //         if ($toUser) {

    //             $modules = $this->record->module;

    //             $moduleText = count($modules)
    //                 ? implode(', ', $modules)
    //                 : 'All Modules';
    //             // 🔹 Handle null safely
    //             if (empty($module)) {
    //                 $module = 'All Modules';
    //             }

    //             // 🔹 If JSON / multiple
    //             if (is_array($module)) {
    //                 $module = implode(', ', $module);
    //             }

    //             $toUser->notify(
    //                 new \App\Notifications\DelegationActivatedNotification(
    //                     $module,
    //                     auth()->user()->name
    //                 )
    //             );

    //             Notification::make()
    //                 ->title("Delegation Assigned")
    //                 ->body("You have been delegated approval for {$moduleText} by " . auth()->user()->name)
    //                 ->actions([
    //                     Action::make('view')
    //                         ->label('View Dashboard')
    //                         ->url(route('filament.admin.pages.dashboard'))
    //                         ->button(),
    //                 ])
    //                 ->sendToDatabase($toUser);
    //         }
    //     }
    // }

    protected function afterCreate(): void
    {
        if ($this->record->is_active) {

            $toUser = \App\Models\User::find($this->record->to_user_id);

            if ($toUser) {

                $modules = $this->record->module;
                $reason  = $this->record->reason;

                // Module formatting
                if (empty($modules)) {
                    $moduleText = 'All Modules';
                } elseif (is_array($modules)) {
                    $moduleText = implode(', ', $modules);
                } else {
                    $moduleText = $modules;
                }

                // Reason formatting
                $reasonText = $reason ?: 'No reason specified';

                $toUser->notify(
                    new \App\Notifications\DelegationActivatedNotification(
                        $moduleText,
                        auth()->user()->name,
                        $reasonText,

                    )
                );

                Notification::make()
                    ->title("Delegation Assigned")
                    ->body("You have been delegated approval for {$moduleText} by " . auth()->user()->name)
                    ->actions([
                        Action::make('view')
                            ->label('View Dashboard')
                            ->url(route('filament.admin.pages.dashboard'))
                            ->button(),
                    ])
                    ->sendToDatabase($toUser);
            }
        }
    }
}
