<?php

namespace App\Repositories\Staff\Transaction;

use App\Models\UsersAppointments;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StaffTransactionRepository implements StaffTransactionRepositoryInterface
{
    public function getAll(?string $date = null, ?string $paymentMethod = null, ?string $paymentType = null): LengthAwarePaginator
    {
        $query = UsersAppointments::query()
            ->notArchived()
            ->with(['user', 'walkInCustomer', 'service', 'therapist', 'addOn'])
            ->latest();

        if ($date) {
            $query->whereDate('appointment_date', $date);
        }

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        if ($paymentType) {
            $query->where('payment_type', $paymentType);
        }

        return $query->latest()->paginate(5)->withQueryString();
    }

    public function getAllForTotals(): Collection
    {
        return UsersAppointments::query()
            ->notArchived()
            ->with(['service'])
            ->latest()
            ->get();
    }
}
