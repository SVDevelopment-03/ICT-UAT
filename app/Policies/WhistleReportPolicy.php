<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\WhistleReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class WhistleReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WhistleReport');
    }

    public function view(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('View:WhistleReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WhistleReport');
    }

    public function update(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('Update:WhistleReport');
    }

    public function delete(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('Delete:WhistleReport');
    }

    public function restore(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('Restore:WhistleReport');
    }

    public function forceDelete(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('ForceDelete:WhistleReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WhistleReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WhistleReport');
    }

    public function replicate(AuthUser $authUser, WhistleReport $whistleReport): bool
    {
        return $authUser->can('Replicate:WhistleReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WhistleReport');
    }

}