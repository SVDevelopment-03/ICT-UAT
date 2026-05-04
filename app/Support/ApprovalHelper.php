<?php

namespace App\Support;

use App\Models\ApprovalRule;
use App\Models\Delegation;
use Illuminate\Support\Facades\Auth;

class ApprovalHelper
{
    public static function ruleFor(string $module): ?ApprovalRule
    {
        return ApprovalRule::where('module', $module)->first();
    }

    public static function userIsCreator(string $module): bool
    {
        $rule = self::ruleFor($module);

        return $rule
            && Auth::user()?->hasRole($rule->creator_role);
    }

    public static function userIsApprover($module): bool
    {
        $user = auth()->user();

        $rule = self::ruleFor($module);

        if (! $rule) {
            return false;
        }

        // Direct role check
        if ($user->hasRole($rule->approver_role)) {
            return true;
        }

        // Delegation check
        $delegation = Delegation::where('to_user_id', $user->id)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->where(function ($q) use ($module) {
                $q->whereNull('module')
                    ->orWhere('module', $module);
            })
            ->first();

        return $delegation !== null;
    }


    public static function userCanSubmit(string $module): bool
    {
        $rule = self::ruleFor($module);

        if (! $rule) {
            return false;
        }

        $user = Auth::user();

        // Allow creator role
        if ($user->hasRole($rule->creator_role)) {
            return true;
        }

        // OPTIONAL: allow approver also to re-submit (recommended)
        if ($user->hasRole($rule->approver_role)) {
            return true;
        }

        return false;
    }
}
