<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PropertyManagers;
use Illuminate\Auth\Access\HandlesAuthorization;

class PropertyManagersPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PropertyManagers');
    }

    public function view(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('View:PropertyManagers');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PropertyManagers');
    }

    public function update(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('Update:PropertyManagers');
    }

    public function delete(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('Delete:PropertyManagers');
    }

    public function restore(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('Restore:PropertyManagers');
    }

    public function forceDelete(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('ForceDelete:PropertyManagers');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PropertyManagers');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PropertyManagers');
    }

    public function replicate(AuthUser $authUser, PropertyManagers $propertyManagers): bool
    {
        return $authUser->can('Replicate:PropertyManagers');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PropertyManagers');
    }

}