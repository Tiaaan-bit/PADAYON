<?php

namespace App\Http\Controllers\User;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\TherapistFeedback;
use App\Models\Therapists;
use App\Models\UsersAppointments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TherapistsController extends Controller
{
    /**
     * Display therapists and their feedback.
     */
    public function index()
    {
        $userId = Auth::id();

        $therapists = Therapists::query()
            ->with([
                'feedbacks' => function ($query) {
                    $query->with('user')->latest();
                },
            ])
            ->withCount('feedbacks')
            ->withAvg('feedbacks', 'rating')
            ->orderByRaw("CASE WHEN status = 'available' THEN 0 ELSE 1 END")
            ->orderByDesc('feedbacks_count')
            ->orderBy('name')
            ->paginate(4, ['*'], 'therapists_page');

        // Retrieve completed appointments belonging to this customer.
        $completedAppointments = UsersAppointments::query()->with('feedback')->where('user_id', $userId)->where('status', AppointmentStatus::COMPLETED)->whereIn('therapist_id', $therapists->pluck('id'))->orderByDesc('appointment_date')->get()->groupBy('therapist_id');

        return view('user.therapist', compact('therapists', 'completedAppointments'));
    }

    /**
     * Submit feedback for a completed appointment.
     */
    public function storeFeedback(Request $request, Therapists $therapist, UsersAppointments $appointment)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($appointment, $therapist, $validated) {
            // Lock the appointment to prevent simultaneous submissions.
            $lockedAppointment = UsersAppointments::query()->whereKey($appointment->id)->lockForUpdate()->firstOrFail();

            // Verify appointment ownership.
            abort_unless((int) $lockedAppointment->user_id === (int) Auth::id(), 403, 'You are not authorized to review this appointment.');

            // Verify the therapist belongs to the appointment.
            abort_unless((int) $lockedAppointment->therapist_id === (int) $therapist->id, 403, 'This appointment does not belong to this therapist.');

            // Only completed appointments can receive feedback.
            abort_unless($lockedAppointment->status === AppointmentStatus::COMPLETED, 403, 'You can only leave feedback after completing your appointment.');

            // Prevent duplicate feedback for the same appointment.
            if ($lockedAppointment->feedback()->exists()) {
                abort(403, 'You have already submitted feedback for this appointment.');
            }

            TherapistFeedback::create([
                'user_id' => Auth::id(),
                'therapist_id' => $therapist->id,
                'appointment_id' => $lockedAppointment->id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);
        });

        return redirect()->route('user.therapists.index')->with('success', 'Thank you for your feedback!');
    }
}
