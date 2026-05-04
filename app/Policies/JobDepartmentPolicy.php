<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\JobDepartment;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobDepartmentPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobDepartment');
    }

    public function view(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('View:JobDepartment');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JobDepartment');
    }

    public function update(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('Update:JobDepartment');
    }

    public function delete(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('Delete:JobDepartment');
    }

    public function restore(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('Restore:JobDepartment');
    }

    public function forceDelete(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('ForceDelete:JobDepartment');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:JobDepartment');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:JobDepartment');
    }

    public function replicate(AuthUser $authUser, JobDepartment $jobDepartment): bool
    {
        return $authUser->can('Replicate:JobDepartment');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:JobDepartment');
    }

}