<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Locations;
use Illuminate\Auth\Access\HandlesAuthorization;

class LocationsPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Locations');
    }

    public function view(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('View:Locations');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Locations');
    }

    public function update(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('Update:Locations');
    }

    public function delete(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('Delete:Locations');
    }

    public function restore(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('Restore:Locations');
    }

    public function forceDelete(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('ForceDelete:Locations');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Locations');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Locations');
    }

    public function replicate(AuthUser $authUser, Locations $locations): bool
    {
        return $authUser->can('Replicate:Locations');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Locations');
    }

}