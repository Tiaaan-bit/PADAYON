<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Staff\Therapist\StaffUpdateTherapistDailyAvailability;
use App\Http\Controllers\Controller;
use App\Models\Therapists;
use App\Repositories\Staff\Therapist\StaffTherapistRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StaffTherapistController extends Controller
{
    public function __construct(private readonly StaffTherapistRepositoryInterface $therapistRepository, private readonly StaffUpdateTherapistDailyAvailability $updateAvailabilityAction) {}

    /**
     * Display therapists and their availability for a selected date.
     */
    public function index(Request $request)
    {
        Gate::authorize('staff.therapist.viewAny');

        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'name' => ['nullable', 'string'],
            'status' => ['nullable', 'in:available,unavailable'],
            'specialty' => ['nullable', 'string'],
        ]);

        $selectedDate = $validated['date'] ?? now('Asia/Manila')->toDateString();

        $therapists = $this->therapistRepository->getTherapists(name: $validated['name'] ?? null, status: $validated['status'] ?? null, specialty: $validated['specialty'] ?? null, date: $selectedDate);

        $names = Therapists::query()->select('name')->distinct()->orderBy('name')->pluck('name');

        $specialties = Therapists::query()->whereNotNull('specialty')->where('specialty', '!=', '')->select('specialty')->distinct()->orderBy('specialty')->pluck('specialty');

        return view('staff.therapist', compact('therapists', 'names', 'specialties', 'selectedDate'));
    }

    /**
     * Update daily therapist availability.
     */
    public function update(Request $request, Therapists $therapist)
    {
        Gate::authorize('staff.therapist.update', $therapist);

        $validated = $request->validate([
            'status' => ['required', 'in:available,unavailable'],
            'date' => ['required', 'date_format:Y-m-d'],

            'name' => ['nullable', 'string'],
            'filter_status' => ['nullable', 'in:available,unavailable'],
            'specialty' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $this->updateAvailabilityAction->execute($therapist, $validated['date'], $validated['status']);

        return redirect()
            ->route('staff.therapists', [
                'date' => $validated['date'],
                'name' => $validated['name'] ?? null,
                'status' => $validated['filter_status'] ?? null,
                'specialty' => $validated['specialty'] ?? null,
                'page' => $validated['page'] ?? null,
            ])
            ->with('success', 'Therapist availability updated successfully.');
    }
}
