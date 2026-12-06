<?php

namespace App\Actions\Staff\Appointment;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Events\Admin\Appointment\AppointmentStatusChanged;
use App\Models\UsersAppointments;
use App\Repositories\Staff\Appointment\StaffAppointmentRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StaffUpdateAppointmentStatus
{
    public function __construct(protected StaffAppointmentRepositoryInterface $appointmentRepository) {}

    public function execute(UsersAppointments $appointment, AppointmentStatus $newStatus): UsersAppointments
    {
        [$updatedAppointment, $oldStatus] = DB::transaction(function () use ($appointment, $newStatus) {
            $appointment = UsersAppointments::query()->lockForUpdate()->findOrFail($appointment->id);

            $oldStatus = $appointment->status;

            /*
            |--------------------------------------------------------------------------
            | Pending branch appointment
            |--------------------------------------------------------------------------
            */

            if ($appointment->status === AppointmentStatus::PENDING && $appointment->payment_method === 'branch') {
                $allowedStatuses = [AppointmentStatus::CONFIRMED, AppointmentStatus::REJECTED, AppointmentStatus::CANCELLED, AppointmentStatus::NO_SHOW];

                if (!in_array($newStatus, $allowedStatuses, true)) {
                    throw ValidationException::withMessages([
                        'status' => 'The selected appointment status is not allowed.',
                    ]);
                }

                // No Show is only allowed after the scheduled appointment ends.
                if ($newStatus === AppointmentStatus::NO_SHOW) {
                    $this->ensureAppointmentHasEnded($appointment);
                }

                $appointment = $this->appointmentRepository->updateStatus($appointment, $newStatus);

                // Pending branch appointments have not received payment.
                // Do not overwrite an existing paid payment status.
                if (in_array($newStatus, [AppointmentStatus::REJECTED, AppointmentStatus::CANCELLED, AppointmentStatus::NO_SHOW], true) && $appointment->payment_status !== 'paid') {
                    $appointment->update([
                        'payment_status' => 'unpaid',
                    ]);
                }

                return [$appointment->refresh(), $oldStatus];
            }

            /*
            |--------------------------------------------------------------------------
            | Confirmed appointment: mark No Show
            |--------------------------------------------------------------------------
            */

            if ($appointment->status === AppointmentStatus::CONFIRMED && $newStatus === AppointmentStatus::NO_SHOW) {
                $this->ensureAppointmentHasEnded($appointment);

                $appointment = $this->appointmentRepository->updateStatus($appointment, AppointmentStatus::NO_SHOW);

                // Do not change payment_status or amount_paid.
                // A paid GCash appointment remains paid.

                return [$appointment->refresh(), $oldStatus];
            }

            throw ValidationException::withMessages([
                'status' => 'This appointment status transition is not allowed.',
            ]);
        });

        AppointmentStatusChanged::dispatch($updatedAppointment, $oldStatus, $newStatus);

        return $updatedAppointment;
    }

    /**
     * Ensure the scheduled appointment has already ended.
     */
    private function ensureAppointmentHasEnded(UsersAppointments $appointment): void
    {
        if (!$appointment->appointment_date || !$appointment->appointment_end_time) {
            throw ValidationException::withMessages([
                'status' => 'The appointment end time is unavailable.',
            ]);
        }

        $appointmentDate = Carbon::parse($appointment->appointment_date, 'Asia/Manila')->format('Y-m-d');

        $appointmentEnd = Carbon::parse($appointmentDate . ' ' . $appointment->appointment_end_time, 'Asia/Manila');

        if (now('Asia/Manila')->lessThan($appointmentEnd)) {
            throw ValidationException::withMessages([
                'status' => 'This appointment cannot be marked as No Show before its scheduled end time.',
            ]);
        }
    }
}
