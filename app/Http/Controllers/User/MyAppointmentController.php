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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Notifications\TherapistChangeConfirmedNotification;
use App\Models\TherapistDailyAvailability;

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
            ->whereDoesntHave('dailyAvailabilities', function ($query) use ($date) {
                $query->whereDate('availability_date', $date)->where('status', 'unavailable');
            })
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

        $isPendingBranch = $appointment->status === AppointmentStatus::PENDING && $appointment->payment_method === 'branch';

        $isConfirmedGcash = $appointment->status === AppointmentStatus::CONFIRMED && $appointment->payment_method === 'gcash';

        if (!$isPendingBranch && !$isConfirmedGcash) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        // Ensure appointment date and time are available.
        if (!$appointment->appointment_date || !$appointment->appointment_time) {
            return back()->with('error', 'Unable to verify the appointment schedule.');
        }

        // Check if the appointment has already started.
        $timezone = 'Asia/Manila';

        $appointmentStart = Carbon::parse($appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->appointment_time, $timezone);

        if (now($timezone)->greaterThanOrEqualTo($appointmentStart)) {
            return back()->with('error', 'This appointment can no longer be cancelled because it has already started.');
        }

        // Cancel appointment.
        $appointment->update([
            'status' => AppointmentStatus::CANCELLED,
        ]);

        // Only pending branch appointments should remain unpaid.
        // Do not overwrite the payment status of paid GCash appointments.
        if ($isPendingBranch) {
            $appointment->update([
                'payment_status' => 'unpaid',
            ]);
        }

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

        $therapist = Therapists::query()
            ->where('id', $validated['therapist_id'])
            ->where('status', 'available')
            ->whereDoesntHave('dailyAvailabilities', function ($query) use ($date) {
                $query->whereDate('availability_date', $date)->where('status', 'unavailable');
            })
            ->first();

        if (!$therapist) {
            return response()->json(
                [
                    'message' => 'The selected therapist is unavailable on this date. Please choose another therapist.',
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

        /*
|--------------------------------------------------------------------------
| Prepare Existing Appointment Ranges
|--------------------------------------------------------------------------
*/

        $appointmentRanges = $appointments
            ->map(fn($existingAppointment) => $this->getAppointmentRangeForReschedule($existingAppointment))
            ->all();

        $slots = [];

        foreach ($windows as $window) {
            $opening = $window['opening'];
            $closing = $window['closing'];

            for (
                $slotStart = $opening->copy();
                $slotStart->lt($closing);
                $slotStart->addMinutes(30)
            ) {
                /*
        |--------------------------------------------------------------------------
        | Exclude Past Time Slots
        |--------------------------------------------------------------------------
        */

                if (
                    $selectedDate->isSameDay(Carbon::now($timezone)->startOfDay()) &&
                    $slotStart->lte(Carbon::now($timezone))
                ) {
                    continue;
                }

                /*
        |--------------------------------------------------------------------------
        | Check Whether the 30-Minute Display Slot Is Booked
        |--------------------------------------------------------------------------
        */

                $displayEnd = $slotStart->copy()->addMinutes(30);

                if ($displayEnd->gt($closing)) {
                    $displayEnd = $closing->copy();
                }

                $isBooked = false;

                foreach ($appointmentRanges as $existingRange) {
                    $hasOverlap =
                        $slotStart->lt($existingRange['end']) &&
                        $displayEnd->gt($existingRange['start']);

                    if ($hasOverlap) {
                        $isBooked = true;
                        break;
                    }
                }

                /*
        |--------------------------------------------------------------------------
        | Display Genuine Booked Slots
        |--------------------------------------------------------------------------
        */

                if ($isBooked) {
                    $slots[] = [
                        'start' => $slotStart->format('H:i'),
                        'end' => $displayEnd->format('H:i'),
                        'label' => $slotStart->format('g:i A') . ' - ' . $displayEnd->format('g:i A'),
                        'date_label' => $selectedDate->format('F j, Y'),
                        'available' => false,
                        'status' => 'booked',
                    ];

                    continue;
                }

                /*
        |--------------------------------------------------------------------------
        | Find the Next Appointment
        |--------------------------------------------------------------------------
        */

                $nextBookingStart = $closing->copy();

                foreach ($appointmentRanges as $existingRange) {
                    if (
                        $existingRange['start']->gt($slotStart) &&
                        $existingRange['start']->lt($nextBookingStart)
                    ) {
                        $nextBookingStart = $existingRange['start']->copy();
                    }
                }

                /*
        |--------------------------------------------------------------------------
        | Calculate Remaining Continuous Free Time
        |--------------------------------------------------------------------------
        */

                $availableMinutes = (int) $slotStart->diffInMinutes($nextBookingStart);

                /*
        |--------------------------------------------------------------------------
        | Hide Slots That Cannot Fit the Full Appointment
        |--------------------------------------------------------------------------
        */

                if ($availableMinutes < $requiredMinutes) {
                    continue;
                }

                $slotEnd = $slotStart->copy()->addMinutes($requiredMinutes);

                if ($slotEnd->gt($closing)) {
                    continue;
                }

                /*
        |--------------------------------------------------------------------------
        | Available Slot
        |--------------------------------------------------------------------------
        */

                $slots[] = [
                    'start' => $slotStart->format('H:i'),
                    'end' => $slotEnd->format('H:i'),
                    'label' => $slotStart->format('g:i A') . ' - ' . $slotEnd->format('g:i A'),
                    'date_label' => $selectedDate->format('F j, Y'),
                    'available' => true,
                    'status' => 'available',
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

    /**
     * Get available replacement therapists for a pending therapist-change request.
     */
    public function availableTherapistChangeTherapists(UsersAppointments $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        if ($appointment->therapist_change_status !== 'pending') {
            return response()->json(
                [
                    'message' => 'There is no pending therapist change request for this appointment.',
                ],
                422,
            );
        }

        $status = $appointment->status instanceof \BackedEnum ? $appointment->status->value : $appointment->status;

        if (!in_array($status, [AppointmentStatus::PENDING->value, AppointmentStatus::CONFIRMED->value], true)) {
            return response()->json(
                [
                    'message' => 'This appointment is no longer eligible for a therapist change.',
                ],
                422,
            );
        }

        $timezone = 'Asia/Manila';

        $appointmentDate = Carbon::parse($appointment->appointment_date, $timezone);
        $appointmentRange = $this->getAppointmentRangeForReschedule($appointment);

        if ($appointmentRange['start']->lessThanOrEqualTo(Carbon::now($timezone))) {
            return response()->json(
                [
                    'message' => 'This appointment has already started or passed. A therapist change can no longer be requested.',
                ],
                422,
            );
        }

        $weekNumber = (int) ceil($appointmentDate->day / 7);

        // Only therapists assigned to the appointment's original week.
        $assignedTherapistIds = TherapistWeeklyAssignment::query()->where('year', $appointmentDate->year)->where('month', $appointmentDate->month)->where('week_number', $weekNumber)->pluck('therapist_id');

        $therapists = Therapists::query()
            ->where('status', 'available')
            ->whereIn('id', $assignedTherapistIds)
            ->where('id', '!=', $appointment->therapist_id)
            ->whereDoesntHave('dailyAvailabilities', function ($query) use ($appointmentDate) {
                $query->whereDate('availability_date', $appointmentDate->toDateString())->where('status', 'unavailable');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'image']);

        $previousDate = $appointmentDate->copy()->subDay()->toDateString();
        $currentDate = $appointmentDate->toDateString();

        $availableTherapists = $therapists
            ->filter(function ($therapist) use ($appointment, $appointmentRange, $previousDate, $currentDate) {
                $existingAppointments = UsersAppointments::query()
                    ->where('therapist_id', $therapist->id)
                    ->where('id', '!=', $appointment->id)
                    ->where(function ($query) use ($previousDate, $currentDate) {
                        $query->whereDate('appointment_date', $previousDate)->orWhereDate('appointment_date', $currentDate);
                    })
                    ->whereNotIn('status', [AppointmentStatus::CANCELLED->value, AppointmentStatus::REJECTED->value, AppointmentStatus::FAILED->value, AppointmentStatus::NO_SHOW->value])
                    ->get();

                foreach ($existingAppointments as $existingAppointment) {
                    $existingRange = $this->getAppointmentRangeForReschedule($existingAppointment);

                    $hasOverlap = $appointmentRange['start']->lt($existingRange['end']) && $appointmentRange['end']->gt($existingRange['start']);

                    if ($hasOverlap) {
                        return false;
                    }
                }

                return true;
            })
            ->values();

        return response()->json([
            'reason' => $appointment->therapist_change_reason,
            'therapists' => $availableTherapists,
        ]);
    }

    /**
     * Confirm the customer's selected replacement therapist.
     */
    public function confirmTherapistChange(Request $request, UsersAppointments $appointment)
    {
        abort_unless($appointment->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'therapist_id' => ['required', 'integer', 'exists:therapists,id'],
        ]);

        $timezone = 'Asia/Manila';

        $newTherapist = DB::transaction(function () use ($appointment, $validated, $timezone) {
            // Lock the appointment to prevent duplicate confirmations.
            $lockedAppointment = UsersAppointments::query()->whereKey($appointment->id)->lockForUpdate()->firstOrFail();

            if ($lockedAppointment->user_id !== Auth::id()) {
                abort(403);
            }

            if ($lockedAppointment->therapist_change_status !== 'pending') {
                throw ValidationException::withMessages([
                    'therapist_id' => 'This therapist change request has already been answered.',
                ]);
            }

            $status = $lockedAppointment->status instanceof \BackedEnum ? $lockedAppointment->status->value : $lockedAppointment->status;

            if (!in_array($status, [AppointmentStatus::PENDING->value, AppointmentStatus::CONFIRMED->value], true)) {
                throw ValidationException::withMessages([
                    'therapist_id' => 'This appointment is no longer eligible for a therapist change.',
                ]);
            }

            $appointmentDate = Carbon::parse($lockedAppointment->appointment_date, $timezone);
            $appointmentRange = $this->getAppointmentRangeForReschedule($lockedAppointment);

            if ($appointmentRange['start']->lessThanOrEqualTo(Carbon::now($timezone))) {
                throw ValidationException::withMessages([
                    'therapist_id' => 'This appointment has already started or passed.',
                ]);
            }

            // Lock the therapist row so simultaneous confirmations for this
            // therapist are serialized.
            $therapist = Therapists::query()->whereKey($validated['therapist_id'])->lockForUpdate()->first();

            if (!$therapist || $therapist->status !== 'available') {
                throw ValidationException::withMessages([
                    'therapist_id' => 'The selected therapist is no longer available. Please choose another therapist.',
                ]);
            }

            /*
|--------------------------------------------------------------------------
| Verify Daily Therapist Availability
|--------------------------------------------------------------------------
*/

            $dailyAvailability = TherapistDailyAvailability::query()->where('therapist_id', $therapist->id)->whereDate('availability_date', $appointmentDate->toDateString())->lockForUpdate()->first();

            if ($dailyAvailability && $dailyAvailability->status === 'unavailable') {
                throw ValidationException::withMessages([
                    'therapist_id' => 'The selected therapist is unavailable on the appointment date. Please choose another therapist.',
                ]);
            }

            if ((int) $therapist->id === (int) $lockedAppointment->therapist_id) {
                throw ValidationException::withMessages([
                    'therapist_id' => 'Please select a different therapist.',
                ]);
            }

            // Verify the therapist is assigned to the appointment's exact week.
            $weekNumber = (int) ceil($appointmentDate->day / 7);

            $isAssigned = TherapistWeeklyAssignment::query()->where('therapist_id', $therapist->id)->where('year', $appointmentDate->year)->where('month', $appointmentDate->month)->where('week_number', $weekNumber)->exists();

            if (!$isAssigned) {
                throw ValidationException::withMessages([
                    'therapist_id' => 'This therapist is not assigned to the appointment week.',
                ]);
            }

            $previousDate = $appointmentDate->copy()->subDay()->toDateString();
            $currentDate = $appointmentDate->toDateString();

            // Recheck conflicts while the selected therapist is locked.
            $existingAppointments = UsersAppointments::query()
                ->where('therapist_id', $therapist->id)
                ->where('id', '!=', $lockedAppointment->id)
                ->where(function ($query) use ($previousDate, $currentDate) {
                    $query->whereDate('appointment_date', $previousDate)->orWhereDate('appointment_date', $currentDate);
                })
                ->whereNotIn('status', [AppointmentStatus::CANCELLED->value, AppointmentStatus::REJECTED->value, AppointmentStatus::FAILED->value, AppointmentStatus::NO_SHOW->value])
                ->lockForUpdate()
                ->get();

            foreach ($existingAppointments as $existingAppointment) {
                $existingRange = $this->getAppointmentRangeForReschedule($existingAppointment);

                $hasOverlap = $appointmentRange['start']->lt($existingRange['end']) && $appointmentRange['end']->gt($existingRange['start']);

                if ($hasOverlap) {
                    throw ValidationException::withMessages([
                        'therapist_id' => 'The selected therapist has another appointment during this time. Please choose another therapist.',
                    ]);
                }
            }

            // Only update the therapist-change fields.
            $lockedAppointment->update([
                'therapist_id' => $therapist->id,
                'therapist_change_status' => 'completed',
                'therapist_change_responded_at' => Carbon::now($timezone),
            ]);

            return $therapist;
        });

        /*
        |--------------------------------------------------------------------------
        | Send Therapist Change Confirmation Notification
        |--------------------------------------------------------------------------
        */

        // Refresh the appointment after the transaction.
        $appointment->refresh();

        // Load the updated therapist and customer information.
        $appointment->load(['user', 'service', 'therapist', 'addOn']);

        // Send email, database, and SMS notification.
        $appointment->user?->notify(new TherapistChangeConfirmedNotification($appointment));

        return response()->json([
            'message' => 'Your therapist has been changed successfully.',
            'therapist' => [
                'id' => $newTherapist->id,
                'name' => $newTherapist->name,
                'image' => $newTherapist->image,
            ],
        ]);
    }
}
