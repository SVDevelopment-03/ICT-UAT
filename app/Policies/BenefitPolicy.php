<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Benefit;
use Illuminate\Auth\Access\HandlesAuthorization;

class BenefitPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Benefit');
    }

    public function view(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('View:Benefit');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Benefit');
    }

    public function update(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('Update:Benefit');
    }

    public function delete(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('Delete:Benefit');
    }

    public function restore(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('Restore:Benefit');
    }

    public function forceDelete(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('ForceDelete:Benefit');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Benefit');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Benefit');
    }

    public function replicate(AuthUser $authUser, Benefit $benefit): bool
    {
        return $authUser->can('Replicate:Benefit');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Benefit');
    }

}