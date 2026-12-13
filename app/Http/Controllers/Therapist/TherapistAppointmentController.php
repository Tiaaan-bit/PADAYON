<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Enums\Admin\Appointment\AppointmentStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TherapistAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $therapist = auth('therapist')->user();

        $today = Carbon::today('Asia/Manila')->toDateString();

        // Appointments belonging only to the authenticated therapist.
        $baseQuery = $therapist->appointments()->notArchived();

        // Dashboard counts.
        $todayCount = (clone $baseQuery)->whereDate('appointment_date', $today)->count();

        $upcomingCount = (clone $baseQuery)
            ->whereDate('appointment_date', '>', $today)
            ->whereNotIn('status', [AppointmentStatus::CANCELLED->value, AppointmentStatus::REJECTED->value, AppointmentStatus::FAILED->value, AppointmentStatus::NO_SHOW->value])
            ->count();

        $completedCount = (clone $baseQuery)->where('status', AppointmentStatus::COMPLETED->value)->count();

        $totalCount = (clone $baseQuery)->count();

        $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        // Appointment listing.
        $appointmentsQuery = (clone $baseQuery)
            ->with(['user', 'walkInCustomer', 'service', 'addOn'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time');

        // Search customer or service.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $appointmentsQuery->where(function ($query) use ($search) {
                $query
                    ->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('walkInCustomer', function ($walkInQuery) use ($search) {
                        $walkInQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by appointment status.
        if ($request->filled('status')) {
            $appointmentsQuery->where('status', $request->status);
        }

        // Filter by appointment date.
        if ($request->filled('date')) {
            $appointmentsQuery->whereDate('appointment_date', $request->date);
        }

        $appointments = $appointmentsQuery->paginate(5)->withQueryString();

        return view('therapist.appointments.index', compact('therapist', 'appointments', 'todayCount', 'upcomingCount', 'completedCount', 'totalCount'));
    }
}
