<?php

namespace App\Services\Therapist;

use App\Models\Therapists;
use App\Models\UsersAppointments;
use BackedEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class TherapistAppointmentService
{
    private const TIMEZONE = 'Asia/Manila';

    private const EXCLUDED_STATUSES = ['cancelled', 'rejected', 'failed', 'no show'];

    private const WEEKDAYS = [
        'monday' => Carbon::MONDAY,
        'tuesday' => Carbon::TUESDAY,
        'wednesday' => Carbon::WEDNESDAY,
        'thursday' => Carbon::THURSDAY,
        'friday' => Carbon::FRIDAY,
        'saturday' => Carbon::SATURDAY,
        'sunday' => Carbon::SUNDAY,
    ];

    /**
     * Identify an appointment question and retrieve its records.
     *
     * Returns null for questions outside the appointment scope.
     */
    public function contextForQuestion(Therapists $therapist, string $question): ?array
    {
        $question = $this->normalizeQuestion($question);

        if ($question === '') {
            return null;
        }

        $now = Carbon::now(self::TIMEZONE);

        // Next appointment / next customer.
        if (preg_match('/\b(next appointment|next customer|next client|next booking|' . 'upcoming appointment|upcoming customer|' . 'who am i seeing next|who is my next)\b/u', $question)) {
            return $this->getNextAppointment($therapist);
        }

        // This month.
        if (preg_match('/\b(this month|monthly schedule|appointments this month)\b/u', $question)) {
            return $this->getAppointmentsForRange($therapist, $now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'this_month');
        }

        // Next week.
        if (preg_match('/\b(next week|appointments next week|schedule next week)\b/u', $question)) {
            $start = $now->copy()->addWeek()->startOfWeek(Carbon::MONDAY);

            return $this->getAppointmentsForRange($therapist, $start, $start->copy()->endOfWeek(Carbon::SUNDAY), 'next_week');
        }

        // This week.
        if (preg_match('/\b(this week|appointments this week|schedule this week)\b/u', $question)) {
            return $this->getAppointmentsForRange($therapist, $now->copy()->startOfWeek(Carbon::MONDAY), $now->copy()->endOfWeek(Carbon::SUNDAY), 'this_week');
        }

        // Tomorrow.
        if (preg_match('/\b(tomorrow|tomorrows|next day)\b/u', $question)) {
            $date = $now->copy()->addDay();

            return $this->getAppointmentsForRange($therapist, $date, $date, 'tomorrow');
        }

        // Today.
        if (preg_match('/\b(today|todays|tonight)\b/u', $question)) {
            return $this->getAppointmentsForRange($therapist, $now, $now, 'today');
        }

        // Specific weekday: Tuesday, this Tuesday, next Tuesday, sa Martes.
        if (preg_match('/\b(?:(this|next)\s+)?(?:on\s+)?(monday|tuesday|wednesday|thursday|friday|saturday|sunday)\b/u', $question, $matches)) {
            $period = $matches[1] ?? '';
            $weekday = $matches[2];

            $targetDay = self::WEEKDAYS[$weekday];

            if ($period === 'this') {
                $date = $now
                    ->copy()
                    ->startOfWeek(Carbon::MONDAY)
                    ->addDays($targetDay - Carbon::MONDAY);
            } elseif ($period === 'next') {
                $date = $now
                    ->copy()
                    ->startOfWeek(Carbon::MONDAY)
                    ->addWeek()
                    ->addDays($targetDay - Carbon::MONDAY);
            } else {
                $daysUntil = ($targetDay - $now->dayOfWeek + 7) % 7;

                $date = $now->copy()->addDays($daysUntil);
            }

            return $this->getAppointmentsForRange($therapist, $date, $date, 'specific_date');
        }

        // Specific month-name date.
        $namedDate = $this->extractNamedDate($question, $now);

        if ($namedDate !== null) {
            return $this->getAppointmentsForRange($therapist, $namedDate, $namedDate, 'specific_date');
        }

        // Explicit date: YYYY-MM-DD or MM/DD/YYYY.
        if (preg_match('/\b(\d{4}-\d{2}-\d{2})\b/u', $question, $matches)) {
            try {
                $date = Carbon::createFromFormat('!Y-m-d', $matches[1], self::TIMEZONE);

                if (!$date || $date->format('Y-m-d') !== $matches[1]) {
                    return null;
                }

                return $this->getAppointmentsForRange($therapist, $date, $date, 'specific_date');
            } catch (Throwable) {
                return null;
            }
        }

        if (preg_match('/\b(\d{1,2})\/(\d{1,2})\/(\d{4})\b/u', $question, $matches)) {
            try {
                $date = Carbon::createFromFormat('!m/d/Y', $matches[1] . '/' . $matches[2] . '/' . $matches[3], self::TIMEZONE);

                if (!$date || $date->format('m/d/Y') !== $matches[1] . '/' . $matches[2] . '/' . $matches[3]) {
                    return null;
                }

                return $this->getAppointmentsForRange($therapist, $date, $date, 'specific_date');
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    /**
     * Normalize common Filipino expressions.
     */
    private function normalizeQuestion(string $question): string
    {
        $question = mb_strtolower(trim($question));

        $translations = [
            'sa susunod na linggo' => 'next week',
            'susunod na linggo' => 'next week',
            'ngayong linggo' => 'this week',
            'sa linggong ito' => 'this week',
            'ngayong buwan' => 'this month',
            'sa buwang ito' => 'this month',
            'sa susunod na buwan' => 'next month',

            'ano ang schedule ko' => 'what is my schedule',
            'ano ang mga appointment ko' => 'what are my appointments',
            'mga appointment ko' => 'my appointments',
            'appointment ko' => 'my appointment',

            'sino ang susunod kong customer' => 'who is my next customer',
            'sino ang susunod kong kliyente' => 'who is my next client',
            'sino ang customer ko' => 'who is my customer',

            'lahat ng appointment ko' => 'all my appointments',
            'lahat ng schedule ko' => 'all my appointments',

            'lunes' => 'monday',
            'martes' => 'tuesday',
            'miyerkules' => 'wednesday',
            'huwebes' => 'thursday',
            'biyernes' => 'friday',
            'sabado' => 'saturday',
            'linggo' => 'sunday',

            'bukas' => 'tomorrow',
            'ngayon' => 'today',
            'mamaya' => 'today',
            'ngayong araw' => 'today',
        ];

        uksort($translations, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        foreach ($translations as $filipino => $english) {
            $question = preg_replace('/(?<!\p{L})' . preg_quote($filipino, '/') . '(?!\p{L})/u', $english, $question) ?? $question;
        }

        return preg_replace('/\s+/u', ' ', $question) ?? $question;
    }

    /**
     * Extract dates such as December 28, Dec 28,
     * December 28, 2026, and 28 December 2026.
     */
    private function extractNamedDate(string $question, Carbon $now): ?Carbon
    {
        $months = [
            'january|jan' => 1,
            'february|feb' => 2,
            'march|mar' => 3,
            'april|apr' => 4,
            'may' => 5,
            'june|jun' => 6,
            'july|jul' => 7,
            'august|aug' => 8,
            'september|sep|sept' => 9,
            'october|oct' => 10,
            'november|nov' => 11,
            'december|dec' => 12,
        ];

        $monthPattern = implode('|', array_keys($months));

        $patterns = [
            // December 28, 2026 or Dec 28
            '/\b(' . $monthPattern . ')\s+(\d{1,2})(?:st|nd|rd|th)?(?:,?\s+(\d{4}))?\b/iu',

            // 28 December 2026 or 28 December
            '/\b(\d{1,2})(?:st|nd|rd|th)?\s+(' . $monthPattern . ')(?:,?\s+(\d{4}))?\b/iu',
        ];

        foreach ($patterns as $index => $pattern) {
            if (!preg_match($pattern, $question, $matches)) {
                continue;
            }

            if ($index === 0) {
                $monthName = mb_strtolower($matches[1]);
                $day = (int) $matches[2];
                $year = isset($matches[3]) && $matches[3] !== '' ? (int) $matches[3] : null;
            } else {
                $day = (int) $matches[1];
                $monthName = mb_strtolower($matches[2]);
                $year = isset($matches[3]) && $matches[3] !== '' ? (int) $matches[3] : null;
            }

            $month = null;

            foreach ($months as $names => $number) {
                if (preg_match('/^(?:' . $names . ')$/iu', $monthName)) {
                    $month = $number;
                    break;
                }
            }

            if ($month === null || $day < 1 || $day > 31) {
                return null;
            }

            // Explicit year.
            if ($year !== null) {
                if (!checkdate($month, $day, $year)) {
                    return null;
                }

                return Carbon::create($year, $month, $day, 0, 0, 0, self::TIMEZONE);
            }

            // No year: use the next upcoming occurrence.
            $year = $now->year;

            if (!checkdate($month, $day, $year)) {
                return null;
            }

            $date = Carbon::create($year, $month, $day, 0, 0, 0, self::TIMEZONE);

            if ($date->lt($now->copy()->startOfDay())) {
                $year++;

                if (!checkdate($month, $day, $year)) {
                    return null;
                }

                $date = Carbon::create($year, $month, $day, 0, 0, 0, self::TIMEZONE);
            }

            return $date;
        }

        return null;
    }

    /**
     * Retrieve all appointments within a date range.
     */
    private function getAppointmentsForRange(Therapists $therapist, Carbon $start, Carbon $end, string $query): array
    {
        $startDate = $start->copy()->startOfDay()->toDateString();
        $endDate = $end->copy()->endOfDay()->toDateString();

        $records = $this->baseQuery($therapist)
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->whereNotIn('status', self::EXCLUDED_STATUSES)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get()
            ->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))
            ->all();

        return $this->buildContext($query, $startDate, $endDate, $records);
    }

    /**
     * Retrieve the next upcoming appointment.
     */
    private function getNextAppointment(Therapists $therapist): array
    {
        $now = Carbon::now(self::TIMEZONE);

        $appointment = $this->baseQuery($therapist)
            ->whereNotIn('status', self::EXCLUDED_STATUSES)
            ->where(function (Builder $query) use ($now) {
                $query->whereDate('appointment_date', '>', $now->toDateString())->orWhere(function (Builder $today) use ($now) {
                    $today->whereDate('appointment_date', $now->toDateString())->where('appointment_time', '>=', $now->format('H:i:s'));
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();

        $records = $appointment ? [$this->formatAppointment($appointment)] : [];

        return $this->buildContext('next_appointment', $now->toDateString(), $now->toDateString(), $records);
    }

    /**
     * Build a consistent appointment context.
     */
    private function buildContext(string $query, string $startDate, string $endDate, array $records): array
    {
        return [
            'query' => $query,
            'timezone' => self::TIMEZONE,
            'date_range' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
            'total_appointments' => count($records),
            'appointments' => $records,
        ];
    }

    /**
     * Format appointment information.
     */
    private function formatAppointment(UsersAppointments $appointment): array
    {
        $service = $appointment->service;
        $addOn = $appointment->addOn;

        $date = $appointment->appointment_date ? Carbon::parse($appointment->appointment_date, self::TIMEZONE) : null;

        $startTime = $appointment->appointment_time ? Carbon::parse($appointment->appointment_time, self::TIMEZONE) : null;

        $endTime = $appointment->appointment_end_time ? Carbon::parse($appointment->appointment_end_time, self::TIMEZONE) : null;

        $status = $appointment->status;

        if ($status instanceof BackedEnum) {
            $status = $status->value;
        }

        return [
            'customer' => $appointment->user?->name ?? ($appointment->walkInCustomer?->name ?? 'Guest customer'),

            'date' => $date?->format('l, F j, Y'),

            'start_time' => $startTime?->format('g:i A') ?? 'Time not specified',

            'end_time' => $endTime?->format('g:i A'),

            'service' => $service?->name ?? 'Service not specified',

            'service_description' => $service?->description,

            'duration_minutes' => $appointment->service_duration ?? $service?->duration_minutes,

            'add_on' => $addOn?->name,

            'add_on_description' => $addOn?->description,

            'status' => strtolower(trim((string) $status)),
        ];
    }

    /**
     * Only retrieve the authenticated therapist's appointments.
     */
    private function baseQuery(Therapists $therapist): Builder
    {
        $relation = $therapist->appointments();

        $relation->with(['user', 'walkInCustomer', 'service', 'addOn']);

        return $relation->getQuery();
    }
}
