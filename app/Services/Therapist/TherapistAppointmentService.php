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

    /*
    |--------------------------------------------------------------------------
    | Main question context
    |--------------------------------------------------------------------------
    */

    /**
     * Identify the therapist's appointment question
     * and return verified database context.
     *
     * Supported categories:
     * - When: Appointment dates and schedules.
     * - Who: Customer information.
     * - What: Appointment and service details.
     */
    public function contextForQuestion(Therapists $therapist, string $question): ?array
    {
        $question = $this->normalizeQuestionLanguage($question);

        $question = preg_replace('/[^\p{L}\p{N}\s:\/-]/u', ' ', $question) ?? $question;

        $question = preg_replace('/\s+/u', ' ', $question) ?? $question;

        if ($question === '') {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Later today
        |--------------------------------------------------------------------------
        */

        if (preg_match('/\blater today\b/u', $question)) {
            return $this->getAppointmentsLaterToday($therapist);
        }

        /*
|--------------------------------------------------------------------------
| All appointments and customers
|--------------------------------------------------------------------------
*/

        $isAllAppointmentsQuestion = (bool) preg_match('/\b(all appointments|all my appointments|my all appointments|' . 'all bookings|all my bookings|my bookings|all customers|' . 'all my customers|my customers|all clients|my clients|' . 'every appointment|every booking|appointment history|' . 'booking history|appointment list|list all appointments|' . 'show all appointments|show my appointments|' . 'how many appointments do i have|how many customers do i have)\b/u', $question);

        if ($isAllAppointmentsQuestion) {
            return $this->getAllAppointmentsContext($therapist);
        }

        /*
        |--------------------------------------------------------------------------
        | Monthly appointments
        |--------------------------------------------------------------------------
        */

        $hasExplicitDate = $this->extractSpecificDate($question) !== null;

        $hasMonthName = (bool) preg_match('/\b(january|february|march|april|may|june|july|august|september|october|november|december)\b/u', $question);

        $isMonthlyQuestion = (bool) preg_match('/\b(this month|monthly|month schedule|monthly schedule|' . 'monthly appointments|appointments this month|' . 'appointments for this month|bookings this month|' . 'bookings for this month|my month schedule|' . 'my monthly schedule|rest of the month|' . 'remaining days this month|next month|appointments next month|' . 'appointments for next month|bookings next month|' . 'schedule this month|schedule for this month|' . 'schedule next month|schedule for next month)\b/u', $question);

        if ($isMonthlyQuestion || ($hasMonthName && !$hasExplicitDate)) {
            $month = $this->extractMonth($question);

            if ($month === null) {
                $month = Carbon::now(self::TIMEZONE)->startOfMonth();

                if (preg_match('/\bnext month\b/u', $question)) {
                    $month->addMonthNoOverflow();
                }
            }

            $start = $month->copy()->startOfMonth()->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();

            $status = $this->detectStatus($question);

            if ($status !== null) {
                return $this->getAppointmentsByStatus($therapist, $status, $start, $end);
            }

            return $this->getMonthContext($therapist, $month);
        }

        /*
        |--------------------------------------------------------------------------
        | Appointment status questions
        |--------------------------------------------------------------------------
        */

        $status = $this->detectStatus($question);

        if ($status !== null) {
            $range = $this->extractDateRange($question);

            if ($range !== null) {
                return $this->getAppointmentsByStatus($therapist, $status, $range['start'], $range['end']);
            }

            $date = $this->extractSpecificDate($question);

            if ($date !== null) {
                return $this->getAppointmentsByStatus($therapist, $status, $date->toDateString(), $date->toDateString());
            }

            return $this->getAppointmentsByStatus($therapist, $status);
        }


        if (preg_match(
            '/\b(who is my customer|who is my next customer|' .
                'who is my next client|who am i seeing next|' .
                'my next customer|my next client)\b/u',
            $question
        )) {
            return $this->getNextAppointmentContext($therapist);
        }

        /*
        |--------------------------------------------------------------------------
        | Next appointment
        |--------------------------------------------------------------------------
        */

        if (preg_match('/\b(next appointment|next client|next customer|' . 'next session|next booking|nearest appointment|' . 'upcoming appointment|upcoming client|upcoming session|' . 'when is my next|who is my next|what is my next|' . 'what service is next|who am i seeing next)\b/u', $question)) {
            return $this->getNextAppointmentContext($therapist);
        }

        /*
        |--------------------------------------------------------------------------
        | Specific date and time period
        |--------------------------------------------------------------------------
        */

        $specificDate = $this->extractSpecificDate($question);

        $timePeriod = $this->detectTimePeriod($question);

        if ($timePeriod !== null) {
            $date = $specificDate ?? Carbon::now(self::TIMEZONE)->startOfDay();

            return $this->getAppointmentsForTimePeriod($therapist, $date->toDateString(), $timePeriod['start'], $timePeriod['end'], $timePeriod['period']);
        }

        /*
        |--------------------------------------------------------------------------
        | Specific date
        |--------------------------------------------------------------------------
        */

        if ($specificDate !== null) {
            return $this->getAppointmentsForDate($therapist, $specificDate->toDateString());
        }

        /*
        |--------------------------------------------------------------------------
        | Weekly appointments
        |--------------------------------------------------------------------------
        */

        if (preg_match('/\b(this week|weekly|week schedule|schedule this week|' . 'rest of the week|remaining days this week|next week|' . 'next next week|week after next|in two weeks|' . 'last week|appointments.*this week|appointments.*next week|' . 'appointments.*last week|schedule.*next week|' . 'schedule.*last week)\b/u', $question)) {
            $range = $this->extractDateRange($question);

            if ($range !== null) {
                return $this->getAppointmentsForRange($therapist, $range['start'], $range['end'], $range['query']);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Tomorrow
        |--------------------------------------------------------------------------
        */

        if (preg_match('/\b(tomorrow|tomorrows|next day)\b/u', $question)) {
            return $this->getTomorrowContext($therapist);
        }

        /*
        |--------------------------------------------------------------------------
        | Today
        |--------------------------------------------------------------------------
        */

        if (preg_match('/\b(today|todays|tonight|this day)\b/u', $question) || preg_match('/\b(who am i seeing|what do i have|' . 'how many do i have|do i have any|' . 'how many appointments|how many clients|' . 'how many bookings|what is my schedule|' . 'whats my schedule)\b/u', $question) || preg_match('/^(my )?(schedule|appointments|bookings|clients|' . 'customers|sessions)( today)?$/u', $question)) {
            return $this->getTodayContext($therapist);
        }

        return null;
    }

    public function getAllAppointmentsContext(Therapists $therapist): array
    {
        $records = $this->baseQuery($therapist)->orderByDesc('appointment_date')->orderByDesc('appointment_time')->get()->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))->all();

        return array_merge(
            [
                'query' => 'all_appointments',
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Conversation follow-ups
    |--------------------------------------------------------------------------
    */

    /**
     * Resolve appointment context using the current question
     * and relevant previous user messages.
     */
    public function contextForConversation(Therapists $therapist, array $messages): ?array
    {
        $userMessages = collect($messages)->where('role', 'user')->pluck('content')->map(fn($content) => trim((string) $content))->filter()->values()->all();

        if ($userMessages === []) {
            return null;
        }

        $latestQuestion = $userMessages[array_key_last($userMessages)];

        if ($this->hasDateReference($latestQuestion) || !$this->isFollowUpQuestion($latestQuestion) || count($userMessages) < 2) {
            return $this->contextForQuestion($therapist, $latestQuestion);
        }

        /*
         * Include up to three previous user questions.
         * This allows consecutive follow-up questions.
         */
        $previousQuestions = array_slice($userMessages, -4, 3);

        $combinedQuestion = implode(' ', $previousQuestions) . ' ' . $latestQuestion;

        return $this->contextForQuestion($therapist, $combinedQuestion);
    }

    /**
     * Determine whether a question contains an explicit date or period.
     */
    private function hasDateReference(string $question): bool
    {
        $question = $this->normalizeQuestionLanguage($question);

        $question = mb_strtolower(trim($question));

        return $this->extractSpecificDate($question) !== null || $this->extractDateRange($question) !== null || (bool) preg_match('/\b(today|tomorrow|tomorrows|tonight|yesterday|' . 'this day|next day|this week|next week|last week|' . 'this month|next month|last month|monthly|weekly|' . 'january|february|march|april|may|june|july|august|' . 'september|october|november|december)\b/u', $question);
    }

    /**
     * Recognize short follow-up questions.
     */
    private function isFollowUpQuestion(string $question): bool
    {
        $question = mb_strtolower(trim($question));

        return (bool) preg_match('/\b(what about|how about|and what|and who|and how|' . 'who else|what else|how many|which ones|list them|' . 'show them|tell me more|more details|sino naman|' . 'ano naman|ilan naman|paano naman|sino pa|' . 'ano pa|alin dito|how long|what time|who is that)\b/u', $question);
    }

    /*
    |--------------------------------------------------------------------------
    | Daily, weekly, and monthly appointment contexts
    |--------------------------------------------------------------------------
    */

    public function getTodayContext(Therapists $therapist): array
    {
        $today = Carbon::now(self::TIMEZONE)->startOfDay();

        $records = $this->appointmentsBetween($therapist, $today->toDateString(), $today->toDateString());

        return array_merge(
            [
                'query' => 'today',
                'date' => $today->format('F j, Y'),
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    public function getTomorrowContext(Therapists $therapist): array
    {
        $tomorrow = Carbon::now(self::TIMEZONE)->addDay()->startOfDay();

        $records = $this->appointmentsBetween($therapist, $tomorrow->toDateString(), $tomorrow->toDateString());

        return array_merge(
            [
                'query' => 'tomorrow',
                'date' => $tomorrow->format('F j, Y'),
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    public function getWeekContext(Therapists $therapist): array
    {
        $now = Carbon::now(self::TIMEZONE);

        $start = $now->copy()->startOfWeek(Carbon::MONDAY);
        $end = $now->copy()->endOfWeek(Carbon::SUNDAY);

        return $this->getAppointmentsForRange($therapist, $start->toDateString(), $end->toDateString(), 'this_week');
    }

    public function getNextWeekContext(Therapists $therapist): array
    {
        $start = Carbon::now(self::TIMEZONE)->addWeek()->startOfWeek(Carbon::MONDAY);

        $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

        return $this->getAppointmentsForRange($therapist, $start->toDateString(), $end->toDateString(), 'next_week');
    }

    public function getMonthContext(Therapists $therapist, ?Carbon $month = null): array
    {
        $month = ($month ?? Carbon::now(self::TIMEZONE))->copy();

        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $records = $this->appointmentsBetween($therapist, $start->toDateString(), $end->toDateString());

        return array_merge(
            [
                'query' => 'monthly',
                'month' => $month->format('F Y'),
                'date_range' => [
                    'start' => $start->toDateString(),
                    'end' => $end->toDateString(),
                ],
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    public function getAppointmentsForDate(Therapists $therapist, string $date): array
    {
        $day = Carbon::parse($date, self::TIMEZONE)->startOfDay();

        return $this->getAppointmentsForRange($therapist, $day->toDateString(), $day->toDateString(), 'specific_date', $day->format('l, F j, Y'));
    }

    public function getAppointmentsLaterToday(Therapists $therapist): array
    {
        $now = Carbon::now(self::TIMEZONE);

        $records = $this->baseQuery($therapist)->whereDate('appointment_date', $now->toDateString())->whereTime('appointment_time', '>=', $now->format('H:i:s'))->whereNotIn('status', self::EXCLUDED_STATUSES)->orderBy('appointment_time')->get()->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))->all();

        return array_merge(
            [
                'query' => 'appointments_later_today',
                'time_period' => 'later_today',
                'date' => $now->format('l, F j, Y'),
                'time_range' => [
                    'start' => $now->format('H:i:s'),
                    'end' => '23:59:59',
                ],
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    public function getAppointmentsForTimePeriod(Therapists $therapist, string $date, string $startTime, string $endTime, string $period): array
    {
        $day = Carbon::parse($date, self::TIMEZONE)->startOfDay();

        $records = $this->baseQuery($therapist)->whereDate('appointment_date', $day->toDateString())->whereTime('appointment_time', '>=', $startTime)->whereTime('appointment_time', '<=', $endTime)->whereNotIn('status', self::EXCLUDED_STATUSES)->orderBy('appointment_time')->get()->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))->all();

        return array_merge(
            [
                'query' => 'appointments_by_time_period',
                'time_period' => $period,
                'date' => $day->format('l, F j, Y'),
                'time_range' => [
                    'start' => $startTime,
                    'end' => $endTime,
                ],
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    public function getAppointmentsForRange(Therapists $therapist, string $startDate, string $endDate, string $query = 'date_range', ?string $label = null): array
    {
        $records = $this->appointmentsBetween($therapist, $startDate, $endDate);

        return array_merge(
            [
                'query' => $query,
                'label' => $label,
                'date_range' => [
                    'start' => $startDate,
                    'end' => $endDate,
                ],
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Appointment status queries
    |--------------------------------------------------------------------------
    */

    public function getAppointmentsByStatus(Therapists $therapist, string $status, ?string $startDate = null, ?string $endDate = null): array
    {
        $now = Carbon::now(self::TIMEZONE);

        $databaseStatus = $this->databaseStatusValue($status);

        $query = $this->baseQuery($therapist)->where('status', $databaseStatus);

        if ($startDate !== null && $endDate !== null) {
            $query->whereBetween('appointment_date', [$startDate, $endDate]);
        } elseif (in_array($status, ['pending', 'confirmed'], true)) {
            $query->whereDate('appointment_date', '>=', $now->toDateString());
        }

        $appointments = $query->orderBy('appointment_date')->orderBy('appointment_time')->get();

        $records = $appointments->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))->all();

        return array_merge(
            [
                'query' => 'appointments_by_status',
                'requested_status' => $status,
                'date_range' => [
                    'start' => $startDate,
                    'end' => $endDate,
                ],
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    private function databaseStatusValue(string $status): string
    {
        return match ($status) {
            'confirmed' => 'confirm',
            'no_show' => 'no show',
            default => $status,
        };
    }

    private function detectStatus(string $question): ?string
    {
        $patterns = [
            'no_show' => '/\b(no show|no shows|no_show|missed appointments)\b/u',
            'cancelled' => '/\b(cancelled|canceled|cancellations)\b/u',
            'rejected' => '/\b(rejected|declined)\b/u',
            'failed' => '/\b(failed|failure)\b/u',
            'pending' => '/\b(pending|awaiting confirmation|waiting for confirmation|unconfirmed)\b/u',
            'confirmed' => '/\b(confirmed|confirmation)\b/u',
            'completed' => '/\b(completed|finished|concluded)\b/u',
        ];

        foreach ($patterns as $status => $pattern) {
            if (preg_match($pattern, $question)) {
                return $status;
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Next appointment
    |--------------------------------------------------------------------------
    */

    public function getNextAppointmentContext(Therapists $therapist): array
    {
        $now = Carbon::now(self::TIMEZONE);

        $today = $now->toDateString();

        $appointment = $this->baseQuery($therapist)
            ->whereNotIn('status', self::EXCLUDED_STATUSES)
            ->where(function (Builder $query) use ($today, $now) {
                $query->whereDate('appointment_date', '>', $today)->orWhere(function (Builder $todayQuery) use ($today, $now) {
                    $todayQuery->whereDate('appointment_date', $today)->where('appointment_time', '>=', $now->format('H:i:s'));
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->first();

        $records = $appointment ? [$this->formatAppointment($appointment)] : [];

        return array_merge(
            [
                'query' => 'next_appointment',
                'date' => $now->format('F j, Y'),
                'timezone' => self::TIMEZONE,
            ],
            $this->summarizeAppointments($records),
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Date and period extraction
    |--------------------------------------------------------------------------
    */

    private function extractDateRange(string $question): ?array
    {
        $now = Carbon::now(self::TIMEZONE);

        if (preg_match('/\b(last week|previous week)\b/u', $question)) {
            $start = $now->copy()->subWeek()->startOfWeek(Carbon::MONDAY);

            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

            return $this->dateRange($start, $end, 'last_week');
        }
        if (preg_match('/\b(next next week|week after next|in two weeks)\b/u', $question)) {
            $start = $now->copy()->addWeeks(2)->startOfWeek(Carbon::MONDAY);

            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

            return $this->dateRange($start, $end, 'week_after_next');
        }

        if (preg_match('/\b(next week)\b/u', $question)) {
            $start = $now->copy()->addWeek()->startOfWeek(Carbon::MONDAY);

            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

            return $this->dateRange($start, $end, 'next_week');
        }

        if (preg_match('/\b(this week|weekly|week schedule)\b/u', $question)) {
            $start = $now->copy()->startOfWeek(Carbon::MONDAY);
            $end = $now->copy()->endOfWeek(Carbon::SUNDAY);

            return $this->dateRange($start, $end, 'this_week');
        }

        if (preg_match('/\b(last month|previous month)\b/u', $question)) {
            $start = $now->copy()->subMonthNoOverflow()->startOfMonth();

            $end = $start->copy()->endOfMonth();

            return $this->dateRange($start, $end, 'last_month');
        }

        if (preg_match('/\b(next month)\b/u', $question)) {
            $start = $now->copy()->addMonthNoOverflow()->startOfMonth();

            $end = $start->copy()->endOfMonth();

            return $this->dateRange($start, $end, 'next_month');
        }

        if (preg_match('/\b(this month|monthly)\b/u', $question)) {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();

            return $this->dateRange($start, $end, 'this_month');
        }

        return null;
    }

    private function dateRange(Carbon $start, Carbon $end, string $query): array
    {
        return [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'query' => $query,
        ];
    }

    private function extractMonth(string $question): ?Carbon
    {
        $months = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];

        $pattern = '/\b(' . implode('|', $months) . ')\b(?:\s+(\d{4}))?/u';

        if (!preg_match($pattern, $question, $matches)) {
            return null;
        }

        $year = isset($matches[2]) ? (int) $matches[2] : Carbon::now(self::TIMEZONE)->year;

        try {
            return Carbon::createFromFormat('!F Y', ucfirst($matches[1]) . ' ' . $year, self::TIMEZONE);
        } catch (Throwable) {
            return null;
        }
    }

    private function extractSpecificDate(string $question): ?Carbon
    {
        $now = Carbon::now(self::TIMEZONE);

        /*
         * Relative dates.
         */

        if (preg_match('/\b(today|todays|tonight|this day)\b/u', $question)) {
            return $now->copy()->startOfDay();
        }

        if (preg_match('/\b(tomorrow|tomorrows|next day)\b/u', $question)) {
            return $now->copy()->addDay()->startOfDay();
        }

        /*
         * This Monday / Next Friday.
         */

        if (preg_match('/\b(this|next)\s+(monday|tuesday|wednesday|thursday|friday|saturday|sunday)\b/u', $question, $matches)) {
            $date = $now->copy()->startOfWeek(Carbon::MONDAY);

            if ($matches[1] === 'next') {
                $date->addWeek();
            }

            return $date->addDays(self::WEEKDAYS[$matches[2]] - Carbon::MONDAY)->startOfDay();
        }

        /*
         * A bare weekday means its next occurrence, including today.
         */

        if (preg_match('/\b(monday|tuesday|wednesday|thursday|friday|saturday|sunday)\b/u', $question, $matches)) {
            $weekday = self::WEEKDAYS[$matches[1]];

            $daysAhead = ($weekday - $now->dayOfWeekIso + 7) % 7;

            return $now->copy()->startOfDay()->addDays($daysAhead);
        }

        /*
         * Explicit date formats.
         */

        $patterns = ['/\b(\d{4}-\d{2}-\d{2})\b/u', '/\b(\d{1,2}\/\d{1,2}\/\d{2,4})\b/u', '/\b((?:january|february|march|april|may|june|july|august|september|october|november|december)\s+\d{1,2}(?:,?\s+\d{4})?)\b/u', '/\b(\d{1,2}\s+(?:january|february|march|april|may|june|july|august|september|october|november|december)(?:\s+\d{4})?)\b/u'];

        foreach ($patterns as $pattern) {
            if (!preg_match($pattern, $question, $matches)) {
                continue;
            }

            try {
                $date = Carbon::parse($matches[1], self::TIMEZONE);

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $matches[1]) && $date->format('Y-m-d') !== $matches[1]) {
                    return null;
                }

                return $date->startOfDay();
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Tagalog and English question normalization
    |--------------------------------------------------------------------------
    */

    /**
     * Normalize common Tagalog expressions into English
     * so appointment detection can understand them.
     */
    private function normalizeQuestionLanguage(string $question): string
    {
        $question = mb_strtolower(trim($question));

        $translations = [
            // Monthly periods.
            'sa susunod na buwan' => 'next month',
            'susunod na buwan' => 'next month',
            'ngayon buwan' => 'this month',
            'nakaraang buwan' => 'last month',

            // Weekly periods.
            'ngayon linggong' => 'this week',
            'sa susunod na linggo' => 'next week',
            'nakaraang linggo' => 'last week',

            // Relative dates.
            'ngayon araw' => 'today',
            'sa susunod na araw' => 'tomorrow',

            // Next appointment questions.
            'susunod na appointment' => 'next appointment',
            'susunod na customer' => 'next customer',
            'susunod na kliyente' => 'next client',

            // Question words.
            'ano ang' => 'what is',
            'sino ang' => 'who is',
            'ilan ang' => 'how many',
            'ilan' => 'how many',
            'ano' => 'what',
            'sino' => 'who',
            'may' => 'do I have an ',

            // Weekdays.
            'lunes' => 'monday',
            'martes' => 'tuesday',
            'miyerkules' => 'wednesday',
            'huwebes' => 'thursday',
            'biyernes' => 'friday',
            'sabado' => 'saturday',
            'linggo' => 'sunday',

            // Relative days.
            'ngayon' => 'today',
            'bukas' => 'tomorrow',
            'kahapon' => 'yesterday',

            // Time of day.
            'mamayang umaga' => 'this morning',
            'mamayang hapon' => 'this afternoon',
            'mamayang gabi' => 'this evening',
            'sa umaga' => 'in the morning',
            'sa hapon' => 'in the afternoon',
            'sa gabi' => 'in the evening',
            'mamaya' => 'later today',

            // Appointment questions.
            'ano ang schedule ko' => 'what is my schedule',
            'ano ang mga appointment ko' => 'what are my appointments',
            'ano ang appointment ko' => 'what is my appointment',
            'sino ang mga customer ko' => 'who are my customers',
            'sino sino ang customer ko' => 'who are my customers',
            'sino ang kliyente ko' => 'who is my customer',
            'sino ang susunod kong customer' => 'who is my next customer',
            'ilan ang appointment ko' => 'how many appointments do i have',
            'ilan ang appointments ko' => 'how many appointments do i have',
            'ilan ang customer ko' => 'how many customers do i have',
            'lahat ng appointment ko' => 'all my appointments',
            'lahat ng bookings ko' => 'all my bookings',

            // Date periods.
            'sa susunod na susunod na linggo' => 'week after next',
            'pagkatapos ng susunod na linggo' => 'week after next',
            'ngayong buwan' => 'this month',
            'ngayong linggo' => 'this week',
            'susunod na linggo' => 'next week',
        ];

        // Replace longer phrases before shorter expressions.
        uksort($translations, fn(string $a, string $b) => mb_strlen($b) <=> mb_strlen($a));

        foreach ($translations as $tagalog => $english) {
            $question = preg_replace('/(?<!\p{L})' . preg_quote($tagalog, '/') . '(?!\p{L})/u', $english, $question) ?? $question;
        }

        return $question;
    }

    /*
    |--------------------------------------------------------------------------
    | Time period detection
    |--------------------------------------------------------------------------
    */

    private function detectTimePeriod(string $question): ?array
    {
        $patterns = [
            'morning' => ['/\b(morning|this morning|mamayang umaga|sa umaga)\b/u', 'start' => '05:00:00', 'end' => '11:59:59'],

            'afternoon' => ['/\b(afternoon|this afternoon|mamayang hapon|sa hapon)\b/u', 'start' => '12:00:00', 'end' => '16:59:59'],

            'evening' => ['/\b(evening|this evening|tonight|mamayang gabi|sa gabi)\b/u', 'start' => '17:00:00', 'end' => '23:59:59'],

            'late_night' => ['/\b(late night|late tonight|hatinggabi)\b/u', 'start' => '00:00:00', 'end' => '04:59:59'],
        ];

        foreach ($patterns as $period => $pattern) {
            if (preg_match($pattern[0], $question)) {
                return [
                    'period' => $period,
                    'start' => $pattern['start'],
                    'end' => $pattern['end'],
                ];
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Appointment summaries and formatting
    |--------------------------------------------------------------------------
    */

    private function summarizeAppointments(array $records): array
    {
        $statuses = [];

        $customers = [];

        foreach ($records as $record) {
            $status = $this->normalizeStatus($record['status'] ?? 'unknown');

            if ($status === 'confirm') {
                $status = 'confirmed';
            }

            $statuses[$status] = ($statuses[$status] ?? 0) + 1;

            $customer = $record['customer'] ?? null;

            if ($customer && $customer !== 'Guest customer') {
                $customers[$customer] = $customer;
            }
        }

        return [
            'total_appointments' => count($records),

            'total_customers' => count($customers),

            'customers' => array_values($customers),

            'status_counts' => $statuses,

            'confirmed_appointments' => $statuses['confirmed'] ?? 0,

            'pending_appointments' => $statuses['pending'] ?? 0,

            'appointments' => $records,
        ];
    }

    private function normalizeStatus(mixed $status): string
    {
        if ($status instanceof BackedEnum) {
            $status = $status->value;
        }

        return strtolower(trim((string) $status));
    }

    /**
     * Format appointment details for the AI assistant.
     */
    private function formatAppointment(UsersAppointments $appointment): array
    {
        $status = $this->normalizeStatus($appointment->status);

        $service = $appointment->service;

        $customerName = $appointment->user?->name ?? ($appointment->walkInCustomer?->name ?? 'Guest customer');

        $date = $appointment->appointment_date ? Carbon::parse($appointment->appointment_date, self::TIMEZONE) : null;

        return [
            'customer' => $customerName,

            'service' => $service?->name ?? 'Service not specified',

            'service_description' => $service?->description,

            'duration_minutes' => $appointment->service_duration ?? $service?->duration_minutes,

            'add_on' => $appointment->addOn?->name,

            'date' => $date?->format('l, F j, Y'),

            'date_iso' => $date?->toDateString(),

            'start_time' => $appointment->appointment_time ? Carbon::parse($appointment->appointment_time, self::TIMEZONE)->format('g:i A') : 'Time not specified',

            'end_time' => $appointment->appointment_end_time ? Carbon::parse($appointment->appointment_end_time, self::TIMEZONE)->format('g:i A') : null,

            'status' => $status,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Database query helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Retrieve only the current therapist's appointments.
     */
    private function baseQuery(Therapists $therapist): Builder
    {
        return $therapist
            ->appointments()
            ->with(['user', 'walkInCustomer', 'service', 'addOn'])
            ->getQuery();
    }

    /**
     * Retrieve appointments within a date range.
     */
    private function appointmentsBetween(Therapists $therapist, string $startDate, string $endDate): array
    {
        return $this->baseQuery($therapist)
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->whereNotIn('status', self::EXCLUDED_STATUSES)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get()
            ->map(fn(UsersAppointments $appointment) => $this->formatAppointment($appointment))
            ->all();
    }
}
