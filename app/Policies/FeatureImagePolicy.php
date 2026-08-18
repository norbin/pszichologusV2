<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FeatureImage;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class FeatureImagePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FeatureImage');
    }

    public function view(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('View:FeatureImage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FeatureImage');
    }

    public function update(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('Update:FeatureImage');
    }

    public function delete(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('Delete:FeatureImage');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FeatureImage');
    }

    public function restore(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('Restore:FeatureImage');
    }

    public function forceDelete(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('ForceDelete:FeatureImage');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FeatureImage');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FeatureImage');
    }

    public function replicate(AuthUser $authUser, FeatureImage $featureImage): bool
    {
        return $authUser->can('Replicate:FeatureImage');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FeatureImage');
    }
}
