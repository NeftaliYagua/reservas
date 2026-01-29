<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksPermissions;

class UserPolicy
{
    use ChecksPermissions;

    private const RESOURCE = 'Usuarios';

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
    public function view(User $user, User $model): bool
    {
        if ($this->hasFullAccess($user)) {
            return true;
        }

        if ($model->isSuperuser()) {
            return false;
        }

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
    public function update(User $user, User $model): bool
    {
        if ($this->hasFullAccess($user)) {
            return true;
        }

        if ($model->isSuperuser()) {
            return false;
        }

        return $this->canUpdate($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        if ($this->hasFullAccess($user)) {
            return true;
        }

        if ($model->isSuperuser()) {
            return false;
        }

        return $this->canDelete($user, self::RESOURCE);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return $this->delete($user, $model);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $this->delete($user, $model);
    }

    /**
     * Determine whether the user can perform bulk operations.
     */
    public function bulk(User $user): bool
    {
        return $this->canBulk($user, self::RESOURCE);
    }
}
