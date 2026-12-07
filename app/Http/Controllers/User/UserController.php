<?php

namespace App\Http\Controllers\User;

use App\Enums\Admin\Appointment\AppointmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\UsersAppointments;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\ImagePost;
use App\Models\TherapistWeeklyAssignment;

class UserController extends Controller
{
    private string $timezone = 'Asia/Manila';

    public function dashboard()
    {
        $user = Auth::user();

        $now = Carbon::now($this->timezone);
        $today = $now->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Get Customer Appointments
        |--------------------------------------------------------------------------
        */

        $appointments = UsersAppointments::with(['user', 'service', 'therapist', 'addOn'])
            ->where('user_id', $user->id)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Prepare Appointment Date and Time
        |--------------------------------------------------------------------------
        */

        $appointments = $appointments->map(function ($appointment) {
            $date = Carbon::parse($appointment->appointment_date, $this->timezone)->format('Y-m-d');

            $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . Carbon::parse($appointment->appointment_time, $this->timezone)->format('H:i:s'), $this->timezone);

            $appointment->start_datetime = $start->copy();

            if ($appointment->appointment_end_time) {
                $end = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . Carbon::parse($appointment->appointment_end_time, $this->timezone)->format('H:i:s'), $this->timezone);

                if ($end->lessThanOrEqualTo($start)) {
                    $end->addDay();
                }

                $appointment->end_datetime = $end;
            } else {
                $duration = (int) ($appointment->service_duration_minutes ?? 0) + (int) ($appointment->addons_duration_minutes ?? 0);

                $appointment->end_datetime = $start->copy()->addMinutes($duration);
            }

            return $appointment;
        });

        /*
        |--------------------------------------------------------------------------
        | Published Image Posts
        |--------------------------------------------------------------------------
        */

        $imagePosts = ImagePost::query()->whereNotNull('published_at')->where('published_at', '<=', $now)->latest('published_at')->get();

        /*
        |--------------------------------------------------------------------------
        | Active Appointment Statuses
        |--------------------------------------------------------------------------
        */

        $activeStatuses = [AppointmentStatus::PENDING, AppointmentStatus::CONFIRMED];

        /*
        |--------------------------------------------------------------------------
        | Today's Appointments
        |--------------------------------------------------------------------------
        */

        $todayAppointments = $appointments
            ->filter(function ($appointment) use ($today, $activeStatuses) {
                return in_array($appointment->status, $activeStatuses, true) && $appointment->start_datetime->toDateString() === $today;
            })
            ->sortBy(function ($appointment) {
                return $appointment->start_datetime->timestamp;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Upcoming Appointments
        |--------------------------------------------------------------------------
        */

        $upcomingAppointments = $appointments
            ->filter(function ($appointment) use ($today, $now, $activeStatuses) {
                return in_array($appointment->status, $activeStatuses, true) && $appointment->start_datetime->greaterThan($now) && $appointment->start_datetime->toDateString() !== $today;
            })
            ->sortBy(function ($appointment) {
                return $appointment->start_datetime->timestamp;
            })
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Calendar Appointments
        |--------------------------------------------------------------------------
        | Display ALL appointment statuses in the calendar.
        */

        $calendarAppointments = $appointments
            ->sortBy(function ($appointment) {
                return $appointment->start_datetime->timestamp;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Calendar Events
        |--------------------------------------------------------------------------
        */

        $calendarEvents = $calendarAppointments
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,

                    'date' => $appointment->start_datetime->format('Y-m-d'),

                    'title' => $appointment->service->name ?? 'Appointment',

                    'description' => $appointment->service->description ?? 'Appointment',

                    'time' => $appointment->start_datetime->format('h:i A'),

                    'end_time' => $appointment->end_datetime->format('h:i A'),

                    'status' => $appointment->status?->value ?? 'pending',

                    'user' => $appointment->user->name ?? 'User',

                    'therapist' => $appointment->therapist->name ?? 'Not assigned',
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Published Announcements
        |--------------------------------------------------------------------------
        */

        $posts = Post::query()->whereNotNull('published_at')->where('published_at', '<=', $now)->latest('published_at')->take(5)->get();

        /*
        |--------------------------------------------------------------------------
        | Current Weekly Therapist Assignments
        |--------------------------------------------------------------------------
        */

        $weekNumber = (int) ceil($now->day / 7);

        $therapists = TherapistWeeklyAssignment::query()
            ->where('year', $now->year)
            ->where('month', $now->month)
            ->where('week_number', $weekNumber)
            ->whereHas('therapist', function ($query) {
                $query->where('status', 'available');
            })
            ->with('therapist')
            ->get()
            ->pluck('therapist')
            ->sortBy('name')
            ->take(6)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        */

        return view('user.dashboard', compact('todayAppointments', 'upcomingAppointments', 'calendarEvents', 'posts', 'therapists', 'imagePosts'));
    }
}
