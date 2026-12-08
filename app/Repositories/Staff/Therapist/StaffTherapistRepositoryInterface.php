<?php

namespace App\Repositories\Staff\Therapist;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StaffTherapistRepositoryInterface
{
    public function getTherapists(?string $name = null, ?string $status = null, ?string $specialty = null, int $perPage = 4, ?string $date = null): LengthAwarePaginator;
}
