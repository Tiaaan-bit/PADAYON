<?php

namespace App\Actions\Appointment;

use App\Models\UsersAppointments;
use Illuminate\Validation\ValidationException;
use App\Notifications\TherapistChangeRequestedNotification;

class RequestTherapistChange
{
    public function execute(UsersAppointments $appointment, string $reason): UsersAppointments
    {
        if (!$appointment->user_id) {
            throw ValidationException::withMessages([
                'reason' => 'This appointment does not have an online customer account.',
            ]);
        }

        if ($appointment->therapist_change_status === 'pending') {
            throw ValidationException::withMessages([
                'reason' => 'A therapist change request is already pending for this appointment.',
            ]);
        }

        $status = $appointment->status instanceof \BackedEnum ? $appointment->status->value : $appointment->status;

        if (!in_array($status, ['pending', 'confirm'], true)) {
            throw ValidationException::withMessages([
                'reason' => 'A therapist change request cannot be submitted for this appointment.',
            ]);
        }

        $appointment->update([
            'therapist_change_status' => 'pending',
            'therapist_change_reason' => $reason,
            'therapist_change_requested_at' => now('Asia/Manila'),
            'therapist_change_responded_at' => null,
        ]);

        $appointment->refresh()->load(['user', 'service', 'therapist', 'addOn']);

        $appointment->user?->notify(new TherapistChangeRequestedNotification($appointment));

        return $appointment;
    }
}
