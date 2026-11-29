<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UsersAppointments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentHistoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $paymentsQuery = UsersAppointments::with(['service', 'therapist', 'addOn'])
            ->where('user_id', $user->id);

        if ($request->filled('date')) {
            $paymentsQuery->whereDate('appointment_date', $request->date);
        }

        if ($request->filled('payment_method')) {
            $paymentsQuery->where('payment_method', $request->payment_method);
        }

        if ($request->filled('payment_status')) {
            $paymentsQuery->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $paymentsQuery->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('therapist', function ($therapistQuery) use ($search) {
                        $therapistQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $paymentsQuery
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        return view('user.paymenthistory', compact('payments'));
    }
}
