<?php

namespace App\Repositories\Admin\TherapistAppointment;



interface TherapistAppointmentRepositoryInterface
{
    public function getTherapistAppointmentPageData(array $filters): array;
}
