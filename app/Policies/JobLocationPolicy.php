<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JobLocation;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobLocationPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobLocation');
    }

    public function view(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('View:JobLocation');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JobLocation');
    }

    public function update(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('Update:JobLocation');
    }

    public function delete(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('Delete:JobLocation');
    }

    public function restore(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('Restore:JobLocation');
    }

    public function forceDelete(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('ForceDelete:JobLocation');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JobLocation');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JobLocation');
    }

    public function replicate(AuthUser $authUser, JobLocation $jobLocation): bool
    {
        return $authUser->can('Replicate:JobLocation');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JobLocation');
    }

}