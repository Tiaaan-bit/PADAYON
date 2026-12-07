<?php

namespace App\Actions\Staff\Appointment;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Events\Admin\Appointment\AppointmentStatusChanged;
use App\Models\UsersAppointments;
use App\Repositories\Staff\Appointment\StaffAppointmentRepositoryInterface;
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

                $appointment = $this->appointmentRepository->updateStatus($appointment, $newStatus);

                if (in_array($newStatus, [AppointmentStatus::REJECTED, AppointmentStatus::CANCELLED, AppointmentStatus::NO_SHOW], true) && $appointment->payment_status !== 'paid') {
                    $appointment->update([
                        'payment_status' => 'unpaid',
                    ]);
                }

                return [$appointment->refresh(), $oldStatus];
            }

            /*
            |--------------------------------------------------------------------------
            | Confirmed appointment
            |--------------------------------------------------------------------------
            */

            if ($appointment->status === AppointmentStatus::CONFIRMED) {
                $allowedStatuses = [AppointmentStatus::NO_SHOW, AppointmentStatus::COMPLETED, AppointmentStatus::CANCELLED];

                if (!in_array($newStatus, $allowedStatuses, true)) {
                    throw ValidationException::withMessages([
                        'status' => 'The selected appointment status is not allowed.',
                    ]);
                }

                $appointment = $this->appointmentRepository->updateStatus($appointment, $newStatus);

                // Preserve existing payment_status and amount_paid.
                // This is important for appointments already paid through GCash.

                return [$appointment->refresh(), $oldStatus];
            }

            /*
            |--------------------------------------------------------------------------
            | Final or unsupported status
            |--------------------------------------------------------------------------
            */

            throw ValidationException::withMessages([
                'status' => 'This appointment status transition is not allowed.',
            ]);
        });

        AppointmentStatusChanged::dispatch($updatedAppointment, $oldStatus, $newStatus);

        return $updatedAppointment;
    }
}
