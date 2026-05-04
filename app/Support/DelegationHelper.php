<?php

// namespace App\Support;

// use App\Models\Delegation;
// use App\Models\User;

// class DelegationHelper
// {
//     public static function getDelegatedApprover(User $user, string $module): User
//     {
//         $delegation = Delegation::where('from_user_id', $user->id)
//             ->where('is_active', true)
//             ->whereDate('start_date', '<=', now())
//             ->whereDate('end_date', '>=', now())
//             ->where(function ($q) use ($module) {
//                 $q->whereNull('module')
//                     ->orWhere('module', $module);
//             })
//             ->first();

//         return $delegation ? $delegation->toUser : $user;
//     }
// }



namespace App\Support;

use App\Models\Delegation;
use App\Models\User;

class DelegationHelper
{
    public static function getDelegatedApprover(User $user, string $module): User
    {
        $delegation = Delegation::where('from_user_id', $user->id)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now()->toDateString())
            ->whereDate('end_date', '>=', now()->toDateString())
            ->get()
            ->first(function ($delegation) use ($module) {
                // ✅ FIX: handle array module
                return empty($delegation->module) || in_array($module, $delegation->module);
            });

        return $delegation ? $delegation->toUser : $user;
    }
}
