<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\Appointment\CancelAppointment;
use App\Actions\Admin\Appointment\UpdateAppointmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAppointmentStatusRequest;
use App\Models\UsersAppointments;
use App\Repositories\Admin\Appointment\AppointmentRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Actions\Appointment\RequestTherapistChange;
use App\Actions\Admin\Appointment\ArchiveAppointment;
use App\Actions\Admin\Appointment\RestoreAppointment;
use App\Models\User;

class AdminAppointmentsController extends Controller
{
    public function __construct(protected AppointmentRepositoryInterface $appointmentRepository) {}

    public function index(Request $request): View
    {
        $data = $this->appointmentRepository->getAppointmentPageData($request->all());

        return view('admin.appointments', $data);
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, UsersAppointments $appointment, UpdateAppointmentStatus $updateAppointmentStatus): RedirectResponse
    {
        Gate::authorize('updateStatus', $appointment);

        $updateAppointmentStatus->execute($appointment, AppointmentStatus::from($request->validated('status')));

        return back()->with('success', 'Appointment status updated successfully.');
    }

    public function cancel(UsersAppointments $appointment, CancelAppointment $cancelAppointment): RedirectResponse
    {
        Gate::authorize('cancel', $appointment);

        if ($appointment->status === AppointmentStatus::CANCELLED) {
            return back()->with('error', 'Appointment is already cancelled.');
        }

        $cancelAppointment->execute($appointment);

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function requestTherapistChange(Request $request, UsersAppointments $appointment, RequestTherapistChange $requestTherapistChange): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $requestTherapistChange->execute($appointment, $validated['reason']);

        return back()->with('success', 'Therapist change request sent to the customer successfully.');
    }

    public function archived(Request $request): View
    {
        $data = $this->appointmentRepository->getArchivedAppointmentPageData($request->all());

        return view('admin.archived-appointments', $data);
    }

    public function archive(Request $request, UsersAppointments $appointment, ArchiveAppointment $archiveAppointment): RedirectResponse
    {
        Gate::authorize('archive', $appointment);

        $admin = $request->user();

        if (!$admin instanceof User) {
            abort(403);
        }

        $archiveAppointment->execute($appointment, $admin);

        return back()->with('success', 'Appointment archived successfully.');
    }

    public function restore(UsersAppointments $appointment, RestoreAppointment $restoreAppointment): RedirectResponse
    {
        Gate::authorize('restore', $appointment);

        $restoreAppointment->execute($appointment);

        return back()->with('success', 'Appointment restored successfully.');
    }
}
