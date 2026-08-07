<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ServiceCost;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ServiceCostPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ServiceCost');
    }

    public function view(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('View:ServiceCost');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ServiceCost');
    }

    public function update(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('Update:ServiceCost');
    }

    public function delete(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('Delete:ServiceCost');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ServiceCost');
    }

    public function restore(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('Restore:ServiceCost');
    }

    public function forceDelete(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('ForceDelete:ServiceCost');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ServiceCost');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ServiceCost');
    }

    public function replicate(AuthUser $authUser, ServiceCost $serviceCost): bool
    {
        return $authUser->can('Replicate:ServiceCost');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ServiceCost');
    }
}
