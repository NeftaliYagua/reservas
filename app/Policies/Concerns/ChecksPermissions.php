<?php

declare(strict_types=1);

namespace App\Policies\Concerns;

use App\Models\User;

trait ChecksPermissions
{
    /**
     * Check if user has full access (admin or superuser).
     */
    protected function hasFullAccess(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperuser();
    }

    /**
     * Check if user has permission for a specific resource and action.
     */
    protected function hasPermission(User $user, string $resource, string $action): bool
    {
        if ($this->hasFullAccess($user)) {
            return true;
        }

        if (! $user->isOperator()) {
            return false;
        }

        return $user->hasPermission($resource, $action);
    }

    /**
     * Check if user can view any (lista permission).
     */
    protected function canViewAny(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'lista');
    }

    /**
     * Check if user can view (leer permission).
     */
    protected function canView(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'leer');
    }

    /**
     * Check if user can create (crear permission).
     */
    protected function canCreate(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'crear');
    }

    /**
     * Check if user can update (editar permission).
     */
    protected function canUpdate(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'editar');
    }

    /**
     * Check if user can delete (eliminar permission).
     */
    protected function canDelete(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'eliminar');
    }

    /**
     * Check if user can perform bulk operations (masivo permission).
     */
    protected function canBulk(User $user, string $resource): bool
    {
        return $this->hasPermission($user, $resource, 'masivo');
    }
}
