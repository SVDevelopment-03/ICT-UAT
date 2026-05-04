<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PropertyDevelopers;
use Illuminate\Auth\Access\HandlesAuthorization;

class PropertyDevelopersPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PropertyDevelopers');
    }

    public function view(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('View:PropertyDevelopers');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PropertyDevelopers');
    }

    public function update(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('Update:PropertyDevelopers');
    }

    public function delete(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('Delete:PropertyDevelopers');
    }

    public function restore(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('Restore:PropertyDevelopers');
    }

    public function forceDelete(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('ForceDelete:PropertyDevelopers');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PropertyDevelopers');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PropertyDevelopers');
    }

    public function replicate(AuthUser $authUser, PropertyDevelopers $propertyDevelopers): bool
    {
        return $authUser->can('Replicate:PropertyDevelopers');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PropertyDevelopers');
    }

}