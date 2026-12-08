<?php

namespace App\Repositories\Staff\Therapist;

use App\Models\Therapists;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StaffTherapistRepository implements StaffTherapistRepositoryInterface
{
    public function getTherapists(?string $name = null, ?string $status = null, ?string $specialty = null, int $perPage = 4, ?string $date = null): LengthAwarePaginator
    {
        $date ??= now('Asia/Manila')->toDateString();

        $query = Therapists::query()->with([
            'dailyAvailabilities' => function ($query) use ($date) {
                $query->whereDate('availability_date', $date);
            },
        ]);

        /*
        |--------------------------------------------------------------------------
        | Name Filter
        |--------------------------------------------------------------------------
        */

        if ($name !== null && $name !== '') {
            $query->where('name', $name);
        }

        /*
        |--------------------------------------------------------------------------
        | Specialty Filter
        |--------------------------------------------------------------------------
        */

        if ($specialty !== null && $specialty !== '') {
            $query->where('specialty', $specialty);
        }

        /*
        |--------------------------------------------------------------------------
        | Daily Availability Filter
        |--------------------------------------------------------------------------
        */

        if ($status === 'available') {
            $query->where(function ($query) use ($date) {
                // No record means available by default.
                $query
                    ->whereDoesntHave('dailyAvailabilities', function ($subQuery) use ($date) {
                        $subQuery->whereDate('availability_date', $date);
                    })

                    // Or explicitly marked available.
                    ->orWhereHas('dailyAvailabilities', function ($subQuery) use ($date) {
                        $subQuery->whereDate('availability_date', $date)->where('status', 'available');
                    });
            });
        }

        if ($status === 'unavailable') {
            $query->whereHas('dailyAvailabilities', function ($subQuery) use ($date) {
                $subQuery->whereDate('availability_date', $date)->where('status', 'unavailable');
            });
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }
}
