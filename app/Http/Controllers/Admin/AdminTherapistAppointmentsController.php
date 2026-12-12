<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\TherapistAppointment\TherapistAppointmentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;


class AdminTherapistAppointmentsController extends Controller
{
    public function __construct(protected TherapistAppointmentRepositoryInterface $appointmentRepository) {}

    public function index(Request $request): View
    {
        $data = $this->appointmentRepository->getTherapistAppointmentPageData($request->all());

        return view('admin.therapistappointments', $data);
    }
}
