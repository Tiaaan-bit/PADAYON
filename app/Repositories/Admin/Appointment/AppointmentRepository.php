<?php

namespace App\Repositories\Admin\Appointment;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Models\Services;
use App\Models\UsersAppointments;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function getAppointmentPageData(array $filters): array
    {
        $query = UsersAppointments::query()
            ->notArchived()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn'])
            ->latest();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['service'])) {
            $query->where('service_id', $filters['service']);
        }

        if (!empty($filters['appointment_date'])) {
            $query->whereDate('appointment_date', $filters['appointment_date']);
        }

        // Active appointment statistics only
        $activeAppointments = UsersAppointments::query()->notArchived();

        return [
            'totalAppointments' => (clone $activeAppointments)->count(),

            'totalConfirmed' => (clone $activeAppointments)->where('status', AppointmentStatus::CONFIRMED->value)->count(),

            'totalRejected' => (clone $activeAppointments)->where('status', AppointmentStatus::REJECTED->value)->count(),

            'totalPending' => (clone $activeAppointments)->where('status', AppointmentStatus::PENDING->value)->count(),

            'totalCancelled' => (clone $activeAppointments)->where('status', AppointmentStatus::CANCELLED->value)->count(),

            'totalNoShow' => (clone $activeAppointments)->where('status', AppointmentStatus::NO_SHOW->value)->count(),

            'appointments' => $query->paginate(5)->withQueryString(),

            'services' => Services::orderBy('name')->get(),
        ];
    }

    public function getArchivedAppointmentPageData(array $filters): array
    {
        $query = UsersAppointments::query()
            ->archived()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn', 'archiver'])
            ->latest('archived_at');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['service'])) {
            $query->where('service_id', $filters['service']);
        }

        if (!empty($filters['appointment_date'])) {
            $query->whereDate('appointment_date', $filters['appointment_date']);
        }

        return [
            'totalArchivedAppointments' => UsersAppointments::archived()->count(),

            'appointments' => $query->paginate(10)->withQueryString(),

            'services' => Services::orderBy('name')->get(),
        ];
    }

    public function updateStatus(UsersAppointments $appointment, AppointmentStatus $status): UsersAppointments
    {
        $appointment->update([
            'status' => $status,
        ]);

        return $appointment->refresh();
    }

    public function cancel(UsersAppointments $appointment): UsersAppointments
    {
        $appointment->update([
            'status' => AppointmentStatus::CANCELLED,
        ]);

        return $appointment->refresh();
    }
}
