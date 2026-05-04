<?php

namespace App\Filament\Widgets;

use App\Models\Announcement;
use App\Models\AnnouncementRead;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class UserAnnouncements extends Widget
{
    protected string $view = 'filament.widgets.user-announcements';
    protected int | string | array $columnSpan = 'full';

    // 🔁 Auto refresh every 10 seconds
    protected static ?string $pollingInterval = '10s';

    // public function getAnnouncements()
    // {
    //     $user = Auth::user();

    //     return Announcement::query()

    //         ->where('status', 'published')


    //         ->where(function ($q) {
    //             $q->whereNull('start_date')
    //                 ->orWhere('start_date', '<=', now());
    //         })


    //         ->where(function ($q) {
    //             $q->whereNull('end_date')
    //                 ->orWhere('end_date', '>=', now());
    //         })

    //         // Department filter
    //         ->where(function ($q) use ($user) {
    //             $q->whereHas('departments', function ($q) use ($user) {
    //                 if (!empty($user->department_id)) {
    //                     $q->where('department_id', $user->department_id);
    //                 }
    //             })
    //                 ->orWhereDoesntHave('departments');
    //         })


    //         ->whereDoesntHave('reads', function ($q) use ($user) {
    //             $q->where('user_id', $user->id);
    //         })


    //         ->orderByRaw("
    //     CASE 
    //         WHEN priority = 'high' THEN 1
    //         WHEN priority = 'normal' THEN 2
    //         ELSE 3
    //     END
    // ")

    //         ->latest()
    //         ->limit(3)
    //         ->get();
    // }


    public function getAnnouncements()
    {
        $user = Auth::user();

        $query = Announcement::query()
            ->where('status', 'published')

            // Start date
            ->where(function ($q) {
                $q->whereNull('start_date')
                    ->orWhere('start_date', '<=', now());
            })

            // End date
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            });

        // ✅ SUPER ADMIN → skip all restrictions
        if ($user->hasRole('super_admin')) {

            return $query
                ->latest()
                ->limit(10) // optional: show more
                ->get();
        }

        // 👇 NORMAL USERS (your existing logic)
        return $query

            // Department filter
            ->where(function ($q) use ($user) {
                $q->whereHas('departments', function ($q) use ($user) {
                    if (!empty($user->department_id)) {
                        $q->where('department_id', $user->department_id);
                    }
                })
                    ->orWhereDoesntHave('departments');
            })

            // Hide read
            ->whereDoesntHave('reads', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })

            // Priority sorting
            ->orderByRaw("
            CASE 
                WHEN priority = 'high' THEN 1
                WHEN priority = 'normal' THEN 2
                ELSE 3
            END
        ")

            ->latest()
            ->limit(3)
            ->get();
    }

    public function markAsRead($announcementId)
    {
        AnnouncementRead::updateOrCreate(
            [
                'announcement_id' => $announcementId,
                'user_id' => Auth::id(),
            ],
            [
                'read_at' => now(),
            ]
        );

        // ✅ Refresh widget instantly
        $this->dispatch('$refresh');

        // ✅ Optional notification
        Notification::make()
            ->title('Marked as read')
            ->success()
            ->send();
    }
}
