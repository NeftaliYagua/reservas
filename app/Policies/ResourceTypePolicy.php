<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ResourceType;
use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class ResourceTypePolicy
{
    use ChecksPermissions;

    private const RESOURCE = 'Recursos';

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->canViewAny($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ResourceType $resourceType): bool
    {
        return $this->canView($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->canCreate($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ResourceType $resourceType): bool
    {
        return $this->canUpdate($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ResourceType $resourceType): bool
    {
        return $this->canDelete($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ResourceType $resourceType): bool
    {
        return $this->canDelete($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ResourceType $resourceType): bool
    {
        return $this->canDelete($user, self::RESOURCE);
    }
}
