<?php

namespace App\Http\Controllers\User;

use App\Actions\User\Appointment\RescheduleAppointment;
use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UsersAppointments;
use App\Notifications\AppointmentCancelledNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\AppointmentRescheduledNotification;
use App\Models\WebsiteSetting;
use App\Models\TherapistWeeklyAssignment;
use App\Models\Therapists;

class MyAppointmentController extends Controller
{
    /**
     * Check whether the selected date is closed for appointment bookings.
     */
    private function isBookingClosedForDate(string $date): bool
    {
        $closedDate = WebsiteSetting::query()->whereKey(1)->value('booking_closed_date');

        if (empty($closedDate)) {
            return false;
        }

        $timezone = 'Asia/Manila';

        return Carbon::parse($closedDate, $timezone)->toDateString() === Carbon::parse($date, $timezone)->toDateString();
    }

    public function availableRescheduleTherapists(Request $request, UsersAppointments $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        if ($appointment->status !== AppointmentStatus::CONFIRMED || $appointment->payment_method !== 'gcash') {
            return response()->json(
                [
                    'message' => 'This appointment cannot be rescheduled.',
                ],
                422,
            );
        }

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $date = $validated['date'];
        $timezone = 'Asia/Manila';

        $selectedDate = Carbon::createFromFormat('Y-m-d', $date, $timezone)->startOfDay();

        $today = Carbon::now($timezone)->startOfDay();

        if ($selectedDate->lt($today)) {
            return response()->json(
                [
                    'message' => 'The selected date cannot be in the past.',
                ],
                422,
            );
        }

        if ($this->isBookingClosedForDate($date)) {
            return response()->json(
                [
                    'message' => 'Rescheduling to this date is temporarily unavailable. Please select another date.',
                    'booking_closed' => true,
                ],
                422,
            );
        }

        $weekNumber = (int) ceil($selectedDate->day / 7);

        $therapistIds = TherapistWeeklyAssignment::query()->where('year', $selectedDate->year)->where('month', $selectedDate->month)->where('week_number', $weekNumber)->pluck('therapist_id');

        $therapists = Therapists::query()
            ->where('status', 'available')
            ->whereIn('id', $therapistIds)
            ->orderBy('name')
            ->get(['id', 'name', 'image']);

        return response()->json($therapists);
    }

    public function __construct(private RescheduleAppointment $rescheduleAppointment) {}

    public function index(Request $request)
    {
        $user = Auth::user();

        $appointmentsQuery = UsersAppointments::with(['service', 'therapist', 'addOn'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $appointmentsQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $appointmentsQuery->where(function ($q) use ($search) {
                $q->whereHas('service', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('therapist', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('level', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('appointment_date')) {
            $appointmentsQuery->whereDate('appointment_date', $request->appointment_date);
        }

        $appointments = $appointmentsQuery->orderByDesc('appointment_date')->orderByDesc('appointment_time')->paginate(5)->withQueryString();

        return view('user.myappointments', compact('appointments'));
    }

    public function cancel(UsersAppointments $appointment)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403);
        }

        if ($appointment->user_id !== $user->id) {
            abort(403);
        }

        if ($appointment->status === AppointmentStatus::CANCELLED) {
            return back()->with('error', 'This appointment is already cancelled.');
        }

        if ($appointment->status !== AppointmentStatus::PENDING || $appointment->payment_method !== 'branch') {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update([
            'status' => AppointmentStatus::CANCELLED,
        ]);

        $appointment->update([
            'payment_status' => 'unpaid',
        ]);

        $user->notify(new AppointmentCancelledNotification($appointment));

        return back()->with('success', 'Appointment cancelled successfully.');
    }
    public function showReschedule(UsersAppointments $appointment)
    {
        $user = Auth::user();

        abort_unless($appointment->user_id === $user->id, 403);

        $appointmentDate = Carbon::parse($appointment->appointment_date, 'Asia/Manila');

        if ($appointment->status !== AppointmentStatus::CONFIRMED || $appointment->payment_method !== 'gcash' || $appointmentDate->lt(Carbon::today('Asia/Manila'))) {
            return redirect()->route('user.my-appointments')->with('error', 'This appointment cannot be rescheduled.');
        }

        $appointment->load(['service', 'therapist', 'addOn']);

        return view('user.reschedule-appointment', compact('appointment'));
    }

    public function availableRescheduleSlots(Request $request, UsersAppointments $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        if ($appointment->status !== AppointmentStatus::CONFIRMED || $appointment->payment_method !== 'gcash') {
            return response()->json(
                [
                    'message' => 'This appointment cannot be rescheduled.',
                ],
                422,
            );
        }

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'therapist_id' => ['required', 'integer', 'exists:therapists,id'],
        ]);

        $date = $validated['date'];
        $timezone = 'Asia/Manila';

        $selectedDate = Carbon::createFromFormat('Y-m-d', $date, $timezone)->startOfDay();
        $today = Carbon::now($timezone)->startOfDay();

        if ($this->isBookingClosedForDate($date)) {
            return response()->json(
                [
                    'message' => 'Rescheduling to this date is temporarily unavailable because bookings are closed. Please select another date.',
                    'booking_closed' => true,
                    'date' => $date,
                ],
                422,
            );
        }

        if ($selectedDate->lt($today)) {
            return response()->json(
                [
                    'message' => 'The selected date cannot be in the past.',
                ],
                422,
            );
        }

        $requiredMinutes = (int) $appointment->service_duration_minutes + (int) $appointment->addons_duration_minutes;

        if ($requiredMinutes <= 0) {
            return response()->json(
                [
                    'message' => 'Unable to determine the appointment duration.',
                ],
                422,
            );
        }

        $previousDate = $selectedDate->copy()->subDay()->format('Y-m-d');

        $therapist = Therapists::query()->where('id', $validated['therapist_id'])->where('status', 'available')->first();

        if (!$therapist) {
            return response()->json(
                [
                    'message' => 'The selected therapist is no longer available.',
                ],
                422,
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Verify Therapist Weekly Assignment
    |--------------------------------------------------------------------------
    */

        $weekNumber = (int) ceil($selectedDate->day / 7);

        $isAssigned = TherapistWeeklyAssignment::query()->where('therapist_id', $therapist->id)->where('year', $selectedDate->year)->where('month', $selectedDate->month)->where('week_number', $weekNumber)->exists();

        if (!$isAssigned) {
            return response()->json(
                [
                    'message' => 'This therapist is not assigned to the selected week. Please choose another therapist.',
                ],
                422,
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Get Existing Appointments
    |--------------------------------------------------------------------------
    */

        $appointments = UsersAppointments::query()
            ->where('therapist_id', $therapist->id)
            ->where(function ($query) use ($previousDate, $date) {
                $query->whereDate('appointment_date', $previousDate)->orWhereDate('appointment_date', $date);
            })
            ->where('id', '!=', $appointment->id)
            ->whereNotIn('status', [AppointmentStatus::CANCELLED->value, AppointmentStatus::REJECTED->value, AppointmentStatus::FAILED->value, AppointmentStatus::NO_SHOW->value])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Booking Time Windows
    |--------------------------------------------------------------------------
    */

        $windows = [
            [
                'opening' => $selectedDate->copy()->setTime(0, 0, 0),
                'closing' => $selectedDate->copy()->setTime(1, 0, 0),
            ],
            [
                'opening' => $selectedDate->copy()->setTime(13, 0, 0),
                'closing' => $selectedDate->copy()->addDay()->setTime(0, 0, 0),
            ],
        ];

        $slots = [];

        foreach ($windows as $window) {
            $opening = $window['opening'];
            $closing = $window['closing'];

            for ($slotStart = $opening->copy(); $slotStart->lt($closing); $slotStart->addMinutes(30)) {
                // Do not display past time slots for today.
                if ($selectedDate->isSameDay(Carbon::now($timezone)->startOfDay()) && $slotStart->lte(Carbon::now($timezone))) {
                    continue;
                }

                $slotEnd = $slotStart->copy()->addMinutes($requiredMinutes);

                // The appointment must fit within the booking window.
                if ($slotEnd->gt($closing)) {
                    continue;
                }

                $isAvailable = true;

                foreach ($appointments as $existingAppointment) {
                    $existingRange = $this->getAppointmentRangeForReschedule($existingAppointment);

                    $hasOverlap = $slotStart->lt($existingRange['end']) && $slotEnd->gt($existingRange['start']);

                    if ($hasOverlap) {
                        $isAvailable = false;
                        break;
                    }
                }

                // Return both available and booked slots.
                $slots[] = [
                    'start' => $slotStart->format('H:i'),
                    'end' => $slotEnd->format('H:i'),
                    'label' => $slotStart->format('g:i A') . ' - ' . $slotEnd->format('g:i A'),
                    'date_label' => $selectedDate->format('F j, Y'),
                    'available' => $isAvailable,
                    'status' => $isAvailable ? 'available' : 'booked',
                ];
            }
        }

        return response()->json($slots);
    }

    private function getAppointmentRangeForReschedule(UsersAppointments $appointment): array
    {
        $date = Carbon::parse($appointment->appointment_date, 'Asia/Manila')->format('Y-m-d');

        $start = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . substr($appointment->appointment_time, 0, 5), 'Asia/Manila');

        $end = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . substr($appointment->appointment_end_time, 0, 5), 'Asia/Manila');

        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return [
            'start' => $start,
            'end' => $end,
        ];
    }

    public function reschedule(Request $request, UsersAppointments $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        $appointmentDate = Carbon::parse($appointment->appointment_date, 'Asia/Manila');

        if ($appointment->status !== AppointmentStatus::CONFIRMED || $appointment->payment_method !== 'gcash' || $appointmentDate->lt(Carbon::today('Asia/Manila'))) {
            return redirect()->route('user.my-appointments')->with('error', 'This appointment cannot be rescheduled.');
        }

        $validated = $request->validate([
            'therapist_id' => ['required', 'integer', 'exists:therapists,id'],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],
        ]);

        if ($this->isBookingClosedForDate($validated['appointment_date'])) {
            return back()
                ->withErrors([
                    'appointment_date' => 'Rescheduling to today is temporarily unavailable because today’s bookings are closed. Please select a future date.',
                ])
                ->withInput();
        }

        $this->rescheduleAppointment->execute($appointment, (int) $validated['therapist_id'], $validated['appointment_date'], $validated['appointment_time']);
        // Refresh the appointment so the email contains the new schedule.
        $appointment->refresh();

        $appointment->user?->notify(new AppointmentRescheduledNotification($appointment));

        return redirect()->route('user.my-appointments')->with('success', 'Appointment rescheduled successfully.');
    }
}
