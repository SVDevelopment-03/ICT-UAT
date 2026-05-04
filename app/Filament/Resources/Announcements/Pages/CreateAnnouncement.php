<?php

namespace App\Filament\Resources\Announcements\Pages;

use App\Filament\Resources\Announcements\AnnouncementResource;
use Filament\Resources\Pages\CreateRecord;

use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use App\Models\User;
use Filament\Actions\Action as ActionsAction;
use Illuminate\Support\Facades\Auth;

class CreateAnnouncement extends CreateRecord
{
    protected static string $resource = AnnouncementResource::class;

    protected function afterCreate(): void
    {
        $announcement = $this->record;
        $admin = Auth::user();

        // ✅ Send only if published
        if ($announcement->status !== 'published') {
            return;
        }

        // ✅ Get department IDs
        $departmentIds = $announcement->departments()->pluck('departments.id');

        // ✅ Get users (ALL if no departments)
        $users = User::query()
            ->when($departmentIds->isNotEmpty(), function ($q) use ($departmentIds) {
                $q->whereIn('department_id', $departmentIds);
            })
            ->get();

        foreach ($users as $user) {

            Notification::make('New Announcement')
                ->body("{$admin->name} published '{$announcement->title}'")

                ->actions([
                    ActionsAction::make('view')
                        ->label('View')
                        ->url('/admin') // 👉 change if needed
                        ->button(),
                ])

                ->sendToDatabase($user);
        }

        // ✅ Optional: notify admin (confirmation)
        Notification::make('Announcement Created')
            ->body("A new announcement '{$announcement->title}' has been published.")
            ->success()
            ->sendToDatabase($admin);
    }
}
