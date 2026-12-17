<?php

namespace App\Repositories\Admin\Report;

use App\Repositories\Admin\Report\ReportRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;

class ReportRepository implements ReportRepositoryInterface
{
    /**
     * Revenue query:
     * Include all paid appointments regardless of appointment status.
     */
    private function revenueQuery(Carbon $start, Carbon $end): Builder
    {
        return DB::table('appointments')
            ->whereBetween('appointments.appointment_date', [$start->toDateString(), $end->toDateString()])
            ->where('appointments.payment_status', 'paid');
    }

    /**
     * Appointment query:
     * Only confirmed appointments.
     */
    private function appointmentQuery(Carbon $start, Carbon $end): Builder
    {
        return DB::table('appointments')
            ->whereBetween('appointment_date', [$start->toDateString(), $end->toDateString()])
            ->where('appointments.status', 'completed');
    }

    public function getTotalRevenue(Carbon $start, Carbon $end): float
    {
        return (float) $this->revenueQuery($start, $end)->sum(DB::raw('COALESCE(amount_paid, 0)'));
    }

    public function getTotalAppointments(Carbon $start, Carbon $end): int
    {
        return $this->appointmentQuery($start, $end)->count();
    }

    public function getPeakHours(Carbon $start, Carbon $end): Collection
    {
        return $this->appointmentQuery($start, $end)
            ->selectRaw(
                "
                HOUR(appointment_time) as hour_number,
                DATE_FORMAT(appointment_time, '%h:00 %p') as hour,
                COUNT(*) as total
            ",
            )
            ->groupBy('hour_number', 'hour')
            ->orderBy('hour_number')
            ->get();
    }

    public function getServiceDistribution(Carbon $start, Carbon $end): Collection
    {
        return $this->appointmentQuery($start, $end)
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->selectRaw(
                "
                services.id,
                services.name as service_name,
                services.description,
                services.duration_minutes,
                COUNT(*) as total
            ",
            )
            ->groupBy('services.id', 'services.name', 'services.description', 'services.duration_minutes')
            ->orderByDesc('total')
            ->get();
    }

    public function getDailyRevenue(Carbon $start, Carbon $end): Collection
    {
        return $this->revenueQuery($start, $end)
            ->selectRaw(
                "
                appointment_date,
                SUM(COALESCE(amount_paid, 0)) as total
            ",
            )
            ->groupBy('appointment_date')
            ->pluck('total', 'appointment_date');
    }

    public function getMonthlyRevenue(Carbon $start, Carbon $end): Collection
    {
        return $this->revenueQuery($start, $end)
            ->selectRaw(
                "
                DATE_FORMAT(appointment_date, '%Y-%m') as month,
                SUM(COALESCE(amount_paid, 0)) as total
            ",
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');
    }
}
