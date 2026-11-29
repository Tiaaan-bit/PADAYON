<?php

namespace App\Http\Controllers\Staff;

use App\Actions\Staff\Therapist\StaffUpdateTherapist;
use App\Http\Controllers\Controller;
use App\Models\Therapists;
use App\Repositories\Staff\Therapist\StaffTherapistRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StaffTherapistController extends Controller
{
    public function __construct(private readonly StaffTherapistRepositoryInterface $therapistRepository, private readonly StaffUpdateTherapist $updateTherapistStatusAction) {}

    /**
     * Display the therapist list.
     */
    public function index(Request $request)
    {
        Gate::authorize('staff.therapist.viewAny');

        $therapists = $this->therapistRepository->getTherapists(name: $request->input('name'), status: $request->input('status'), specialty: $request->input('specialty'));

        $names = Therapists::query()->select('name')->distinct()->orderBy('name')->pluck('name');

        $specialties = Therapists::query()->whereNotNull('specialty')->where('specialty', '!=', '')->select('specialty')->distinct()->orderBy('specialty')->pluck('specialty');

        return view('staff.therapist', compact('therapists', 'names', 'specialties'));
    }

    /**
     * Update therapist availability/status.
     */
    public function update(Request $request, Therapists $therapist)
    {
        Gate::authorize('staff.therapist.update', $therapist);

        $validated = $request->validate([
            'status' => ['required', 'in:available,unavailable'],
        ]);

        $this->updateTherapistStatusAction->execute($therapist, $validated['status']);

        return redirect()->route('staff.therapists')->with('success', 'Therapist updated successfully.');
    }
}
