<?php

namespace App\Filament\Resources;

use AlizHarb\ActivityLog\Resources\ActivityLogs\ActivityLogResource as BaseResource;

class ActivityLogResource extends BaseResource
{
    public static function canViewAny(): bool
    {
        // Replace 'super_admin' with your actual role name
        return auth()->check() && auth()->user()->hasRole('super_admin');
    }
}
