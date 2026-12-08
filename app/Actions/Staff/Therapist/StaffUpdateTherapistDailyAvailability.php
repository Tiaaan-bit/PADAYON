<?php

namespace App\Actions\Staff\Therapist;

use App\Models\TherapistDailyAvailability;
use App\Models\Therapists;
use Illuminate\Support\Facades\DB;

class StaffUpdateTherapistDailyAvailability
{
    public function execute(Therapists $therapist, string $date, string $status): TherapistDailyAvailability
    {
        return DB::transaction(function () use ($therapist, $date, $status) {
            return TherapistDailyAvailability::updateOrCreate(
                [
                    'therapist_id' => $therapist->id,
                    'availability_date' => $date,
                ],
                [
                    'status' => $status,
                ],
            );
        });
    }
}
