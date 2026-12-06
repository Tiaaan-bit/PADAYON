<?php

namespace App\Policies\Admin;

use App\Models\User;

class UserPolicy
{
    public function toggleStatus(User $admin, User $user): bool
    {
        return $admin->isAdmin() && !$user->isAdmin();
    }
    public function archive(User $admin, User $user): bool
    {
        return $admin->isAdmin() && $user->isUser();
    }
    public function restore(User $admin, User $user): bool
    {
        return $admin->isAdmin() && $user->isUser();
    }
    public function update(User $admin, User $user): bool
    {
        return $admin->isAdmin() && !$user->isAdmin();
    }
}
