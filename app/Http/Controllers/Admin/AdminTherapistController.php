<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\Therapist\CreateTherapist;
use App\Actions\Admin\Therapist\DeleteTherapist;
use App\Actions\Admin\Therapist\UpdateTherapist;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TherapistStoreRequest;
use App\Http\Requests\Admin\TherapistUpdateRequest;
use App\Models\Therapists;
use App\Models\UsersAppointments;
use App\Repositories\Admin\Therapist\TherapistRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Carbon\Carbon;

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

    public function feedback(Therapists $therapist, TherapistRepositoryInterface $therapists): JsonResponse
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

    /**
     * Display all appointments assigned to a specific therapist.
     */
    public function bookings(Therapists $therapist): JsonResponse
    {
        Gate::authorize('view', $therapist);

        $appointments = UsersAppointments::query()
            ->with(['user:id,name', 'walkInCustomer:id,name,registered_user_id', 'walkInCustomer.registeredUser:id,name', 'service:id,name'])
            ->where('therapist_id', $therapist->id)
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get();

        $statusLabels = [
            'pending' => 'Pending',
            'confirm' => 'Confirmed',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
            'no show' => 'No Show',
            'failed' => 'Failed',
        ];

        $statusColors = [
            'pending' => 'bg-yellow-50 text-yellow-700',
            'confirm' => 'bg-green-50 text-green-700',
            'rejected' => 'bg-red-50 text-red-700',
            'cancelled' => 'bg-gray-100 text-gray-700',
            'no show' => 'bg-orange-50 text-orange-700',
            'failed' => 'bg-red-50 text-red-700',
        ];

        $bookings = $appointments->map(function ($appointment) use ($statusLabels, $statusColors) {
            // Get the stored string value, even though status is enum-cast.
            $status = $appointment->getRawOriginal('status') ?? '';

            $customerName = $appointment->user?->name ?? ($appointment->walkInCustomer?->registeredUser?->name ?? ($appointment->walkInCustomer?->name ?? 'Walk-in Customer'));

            $startTime = $appointment->appointment_time ? Carbon::parse($appointment->appointment_time)->format('g:i A') : 'N/A';

            $endTime = $appointment->appointment_end_time ? Carbon::parse($appointment->appointment_end_time)->format('g:i A') : null;

            $paymentStatus = $appointment->payment_status;

            return [
                'id' => $appointment->id,

                'customer_name' => $customerName,

                'date' => $appointment->appointment_date ? $appointment->appointment_date->format('F d, Y') : 'N/A',

                'time' => $endTime ? "{$startTime} - {$endTime}" : $startTime,

                'service' => $appointment->service?->name ?? 'N/A',

                'status' => $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)),

                'status_color' => $statusColors[$status] ?? 'bg-gray-100 text-gray-700',

                'payment' => $paymentStatus ? ucfirst(str_replace('_', ' ', $paymentStatus)) : 'N/A',
                'price' => '₱' . number_format((float) $appointment->service_price + (float) $appointment->addons_price, 2),
            ];
        });

        return response()->json([
            'therapist' => [
                'id' => $therapist->id,
                'name' => $therapist->name,
            ],

            'total_bookings' => $bookings->count(),

            'bookings' => $bookings->values(),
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
