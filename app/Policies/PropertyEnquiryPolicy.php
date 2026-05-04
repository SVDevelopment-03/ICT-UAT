<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PropertyEnquiry;
use Illuminate\Auth\Access\HandlesAuthorization;

class PropertyEnquiryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PropertyEnquiry');
    }

    public function view(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('View:PropertyEnquiry');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PropertyEnquiry');
    }

    public function update(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('Update:PropertyEnquiry');
    }

    public function delete(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('Delete:PropertyEnquiry');
    }

    public function restore(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('Restore:PropertyEnquiry');
    }

    public function forceDelete(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('ForceDelete:PropertyEnquiry');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PropertyEnquiry');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PropertyEnquiry');
    }

    public function replicate(AuthUser $authUser, PropertyEnquiry $propertyEnquiry): bool
    {
        return $authUser->can('Replicate:PropertyEnquiry');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PropertyEnquiry');
    }

}