<?php

namespace App\Repositories\Staff\Therapist;

use App\Models\Therapists;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StaffTherapistRepository implements StaffTherapistRepositoryInterface
{
    public function getTherapists(?string $name = null, ?string $status = null, ?string $specialty = null, int $perPage = 4): LengthAwarePaginator
    {
        $query = Therapists::query();

        if ($name !== null && $name !== '') {
            $query->where('name', $name);
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if ($specialty !== null && $specialty !== '') {
            $query->where('specialty', $specialty);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }
}
