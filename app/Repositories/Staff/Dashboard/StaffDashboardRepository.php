<?php

namespace App\Repositories\Staff\Dashboard;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Models\Therapists;
use App\Models\UsersAppointments;
use App\Models\TherapistWeeklyAssignment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StaffDashboardRepository implements StaffDashboardRepositoryInterface
{
    /**
     * Appointments scheduled for the selected day.
     */
    public function getTodayAppointments(Carbon $today): Collection
    {
        return UsersAppointments::query()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn'])
            ->whereDate('appointment_date', $today->toDateString())
            ->orderBy('appointment_time')
            ->get();
    }

    /**
     * Appointments scheduled within the selected date range.
     */
    public function getAppointmentsBetweenDates(Carbon $startDate, Carbon $endDate): Collection
    {
        return UsersAppointments::query()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn'])
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();
    }

    /**
     * Total appointments scheduled for today.
     */
    public function getTodayAppointmentsCount(Carbon $today): int
    {
        return UsersAppointments::query()->whereDate('appointment_date', $today->toDateString())->count();
    }

    /**
     * Pending appointments scheduled for today.
     */
    public function getPendingAppointmentsCount(Carbon $today): int
    {
        return UsersAppointments::query()->whereDate('appointment_date', $today->toDateString())->where('status', AppointmentStatus::PENDING->value)->count();
    }

    /**
     * Appointment status counts for today.
     */
    public function getAppointmentStatistics(Carbon $today): Collection
    {
        return UsersAppointments::query()->select('status')->selectRaw('COUNT(*) as total')->whereDate('appointment_date', $today->toDateString())->groupBy('status')->get();
    }

    /**
     * Retrieve therapists for the status panel.
     */
    public function getTherapists(): Collection
    {
        return Therapists::query()->orderBy('name')->get();
    }

    /**
     * Retrieve therapists assigned to the selected fixed 7-day period.
     */
    public function getWeeklyAssignedTherapists(int $year, int $month, int $weekNumber): Collection
    {
        return TherapistWeeklyAssignment::query()->with('therapist')->where('year', $year)->where('month', $month)->where('week_number', $weekNumber)->get()->pluck('therapist')->filter()->unique('id')->values();
    }

    /**
     * Find therapists who have a confirmed appointment in progress now.
     *
     * The appointment status stored in the database is "confirm".
     */
    public function getBusyTherapistIds(Carbon $now): Collection
    {
        return UsersAppointments::query()->whereNotNull('therapist_id')->whereDate('appointment_date', $now->toDateString())->where('status', AppointmentStatus::CONFIRMED->value)->where('appointment_time', '<=', $now->format('H:i:s'))->where('appointment_end_time', '>', $now->format('H:i:s'))->pluck('therapist_id')->unique()->values();
    }
}
