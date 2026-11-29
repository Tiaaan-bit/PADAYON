<?php

namespace App\Repositories\Admin\Therapist;

use App\Models\TherapistFeedback;
use App\Models\Therapists;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TherapistRepository implements TherapistRepositoryInterface
{
    public function getAll(?string $name = null, ?string $status = null, ?string $specialty = null): LengthAwarePaginator
    {
        $query = Therapists::query();

        if ($name) {
            $query->where('name', $name);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($specialty) {
            $query->where('specialty', $specialty);
        }

        return $query->latest()->paginate(4)->withQueryString();
    }

    public function create(array $data): Therapists
    {
        return Therapists::create($data);
    }

    public function update(Therapists $therapist, array $data): Therapists
    {
        $therapist->update($data);

        return $therapist->refresh();
    }

    public function delete(Therapists $therapist): bool
    {
        return $therapist->delete();
    }

    public function getFeedback(Therapists $therapist): Collection
    {
        return TherapistFeedback::query()->with('user:id,name')->where('therapist_id', $therapist->id)->latest()->get();
    }
}
