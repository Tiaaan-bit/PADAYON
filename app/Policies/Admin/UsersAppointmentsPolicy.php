<?php

namespace App\Policies\Admin;

use App\Models\User;
use App\Models\UsersAppointments;

class UsersAppointmentsPolicy
{
    public function updateStatus(User $user, UsersAppointments $appointment): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, UsersAppointments $appointment): bool
    {
        return $user->isAdmin();
    }

    public function markPaid(User $user, UsersAppointments $appointment): bool
    {
        return $user->isAdmin();
    }

    public function archive(User $user, UsersAppointments $appointment): bool
    {
        return $user->isAdmin() && $appointment->isArchivable();
    }

    public function restore(User $user, UsersAppointments $appointment): bool
    {
        return $user->isAdmin() && $appointment->isArchived();
    }
}
