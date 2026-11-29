<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\Therapist\CreateTherapist;
use App\Actions\Admin\Therapist\DeleteTherapist;
use App\Actions\Admin\Therapist\UpdateTherapist;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TherapistStoreRequest;
use App\Http\Requests\Admin\TherapistUpdateRequest;
use App\Models\Therapists;
use App\Repositories\Admin\Therapist\TherapistRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminTherapistController extends Controller
{
    public function index(Request $request, TherapistRepositoryInterface $therapists): View
    {
        $therapistList = $therapists->getAll($request->input('name'), $request->input('status'), $request->input('specialty'));

        return view('admin.therapist', [
            'therapists' => $therapistList,
            'names' => Therapists::query()->select('name')->distinct()->orderBy('name')->pluck('name'),

            'specialties' => Therapists::query()->whereNotNull('specialty')->where('specialty', '!=', '')->select('specialty')->distinct()->orderBy('specialty')->pluck('specialty'),
        ]);
    }

    public function feedback(Therapists $therapist, TherapistRepositoryInterface $therapists): \Illuminate\Http\JsonResponse
    {
        Gate::authorize('view', $therapist);

        $feedback = $therapists->getFeedback($therapist);

        $totalFeedback = $feedback->count();

        $averageRating = $totalFeedback > 0 ? round($feedback->avg('rating'), 1) : 0;

        $ratingDistribution = collect(range(1, 5))->mapWithKeys(
            fn($rating) => [
                $rating => $feedback->where('rating', $rating)->count(),
            ],
        );

        return response()->json([
            'therapist' => [
                'id' => $therapist->id,
                'name' => $therapist->name,
            ],

            'overall' => [
                'average_rating' => $averageRating,
                'total_feedback' => $totalFeedback,
                'rating_distribution' => $ratingDistribution,
            ],

            'feedback' => $feedback
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'user_name' => $item->user?->name ?? 'Anonymous',
                        'rating' => (int) $item->rating,
                        'comment' => $item->comment,
                        'created_at' => $item->created_at?->format('M d, Y'),
                    ];
                })
                ->values(),
        ]);
    }

    public function store(TherapistStoreRequest $request, CreateTherapist $createTherapist): RedirectResponse
    {
        Gate::authorize('create', Therapists::class);

        $createTherapist->execute($request->validated());

        return redirect()->route('admin.therapists')->with('success', 'Therapist account created successfully.');
    }

    public function update(TherapistUpdateRequest $request, Therapists $therapist, UpdateTherapist $updateTherapist): RedirectResponse
    {
        Gate::authorize('update', $therapist);

        $updateTherapist->execute($therapist, $request->validated());

        return redirect()->route('admin.therapists')->with('success', 'Therapist updated successfully.');
    }

    public function destroy(Therapists $therapist, DeleteTherapist $deleteTherapist): RedirectResponse
    {
        Gate::authorize('delete', $therapist);

        $deleteTherapist->execute($therapist);

        return redirect()->route('admin.therapists')->with('success', 'Therapist deleted successfully.');
    }
}
