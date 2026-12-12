<?php

namespace App\Repositories\Admin\TherapistAppointment;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Models\Services;
use App\Models\UsersAppointments;
use App\Models\Therapists;

class TherapistAppointmentRepository implements TherapistAppointmentRepositoryInterface
{
    public function getTherapistAppointmentPageData(array $filters): array
    {
        $query = UsersAppointments::query()
            ->notArchived()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn'])
            ->latest();

        if (!empty($filters['therapist'])) {
            $query->where('therapist_id', $filters['therapist']);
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

            'therapists' => Therapists::orderBy('name')->get(),
        ];
    }
}
