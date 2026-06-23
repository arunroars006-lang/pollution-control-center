<?php

namespace App\Modules\User\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }

    public function view(User $authUser, User $user): bool
    {
        return $authUser->hasAnyRole(['super-admin', 'admin']) || $authUser->id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }

    public function update(User $authUser, User $user): bool
    {
        return $authUser->hasAnyRole(['super-admin', 'admin']);
    }

    public function delete(User $authUser, User $user): bool
    {
        return $authUser->hasRole('super-admin') && $authUser->id !== $user->id;
    }

    public function toggleActive(User $authUser, User $user): bool
    {
        return $authUser->hasAnyRole(['super-admin', 'admin']) && $authUser->id !== $user->id;
    }
}
