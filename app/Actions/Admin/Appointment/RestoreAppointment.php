<?php

namespace App\Actions\Admin\Appointment;

use App\Models\UsersAppointments;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RestoreAppointment
{
    public function execute(UsersAppointments $appointment): UsersAppointments
    {
        DB::transaction(function () use ($appointment) {
            $appointment = UsersAppointments::query()->lockForUpdate()->findOrFail($appointment->id);

            if (!$appointment->isArchived()) {
                throw ValidationException::withMessages([
                    'appointment' => 'This appointment is not archived.',
                ]);
            }

            $appointment->update([
                'archived_at' => null,
                'archived_by' => null,
            ]);
        });

        return $appointment->refresh();
    }
}
