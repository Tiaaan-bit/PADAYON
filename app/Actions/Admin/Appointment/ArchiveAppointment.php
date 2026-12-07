<?php

namespace App\Actions\Admin\Appointment;

use App\Models\User;
use App\Models\UsersAppointments;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArchiveAppointment
{
    public function execute(UsersAppointments $appointment, User $admin): UsersAppointments
    {
        DB::transaction(function () use ($appointment, $admin) {
            $appointment = UsersAppointments::query()->lockForUpdate()->findOrFail($appointment->id);

            if ($appointment->isArchived()) {
                throw ValidationException::withMessages([
                    'appointment' => 'This appointment is already archived.',
                ]);
            }

            if (!$appointment->isArchivable()) {
                throw ValidationException::withMessages([
                    'appointment' => 'Only completed, cancelled, rejected, no-show, and failed appointments can be archived.',
                ]);
            }

            $appointment->update([
                'archived_at' => now(),
                'archived_by' => $admin->id,
            ]);
        });

        return $appointment->refresh();
    }
}
