@extends('layouts.staff')

@section('title', 'Padayon Massage Center - Dashboard')

@section('content')
    @php
        $money = fn($amount) => '₱' . number_format((float) $amount, 2);

        $customerName = function ($appointment) {
            return $appointment->user?->name ?? ($appointment->walkInCustomer?->name ?? 'Walk-in Customer');
        };

        $statusValue = function ($status) {
            return $status instanceof \App\Enums\Admin\Appointment\AppointmentStatus
                ? $status->value
                : (string) $status;
        };

        $statusLabel = function ($appointment) {
            return $appointment->status instanceof \App\Enums\Admin\Appointment\AppointmentStatus
                ? $appointment->status->label()
                : ucfirst((string) $appointment->status);
        };

        $statusClasses = function ($status) use ($statusValue) {
            return match ($statusValue($status)) {
                'confirm' => 'bg-green-100 text-green-800',
                'pending' => 'bg-amber-100 text-amber-800',
                'rejected', 'failed' => 'bg-red-100 text-red-800',
                'cancelled', 'no show' => 'bg-gray-100 text-gray-700',
                default => 'bg-gray-100 text-gray-700',
            };
        };

        $maxAppointmentCount = max(1, (int) $appointmentStatistics->max('count'));

        $paymentStatusLabel = function ($status) {
            $status = strtolower((string) ($status ?? 'unpaid'));

            return match ($status) {
                'paid' => 'Paid',
                'unpaid' => 'Unpaid',
                'pending' => 'Pending',
                'failed' => 'Failed',
                default => ucfirst($status),
            };
        };

        $paymentStatusClasses = function ($status) {
            return match (strtolower((string) ($status ?? 'unpaid'))) {
                'paid' => 'bg-green-100 text-green-800',
                'unpaid' => 'bg-orange-100 text-orange-800',
                'pending' => 'bg-amber-100 text-amber-800',
                'failed' => 'bg-red-100 text-red-800',
                default => 'bg-gray-100 text-gray-700',
            };
        };

        $paymentMethodLabel = function ($method) {
            return match (strtolower((string) ($method ?? ''))) {
                'gcash' => 'GCash',
                'branch' => 'Pay at Counter',
                default => ucfirst((string) ($method ?? 'Not specified')),
            };
        };

        $paymentTypeLabel = function ($type) {
            return match (strtolower((string) ($type ?? ''))) {
                'full' => 'Full Payment',
                'downpayment' => 'Downpayment',
                default => ucfirst((string) ($type ?? '')),
            };
        };

    @endphp

    <div class="min-h-screen bg-[#D6BB9E] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-6">

            {{-- HEADER --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium text-[#6F4E37]">
                        {{ $now->format('l, F j, Y') }}
                    </p>

                    <h1 class="mt-1 text-2xl font-bold text-gray-900 sm:text-3xl">
                        Good {{ $now->hour < 12 ? 'morning' : ($now->hour < 18 ? 'afternoon' : 'evening') }},
                        Staff
                    </h1>

                    <p class="mt-1 text-sm text-gray-600">
                        Here's what's happening today at {{ $websiteSettings?->website_name ?? 'Padayon Massage Center' }}.
                    </p>
                </div>

                <a href="{{ route('staff.quick-book') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    <span class="text-lg leading-none">+</span>
                    Quick Book
                </a>
            </div>


            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Today's Appointments --}}
                <a href="{{ route('staff.dashboard', ['period' => 'today']) }}"
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] p-5 text-center shadow-sm transition
        {{ $appointmentPeriod === 'today'
            ? 'border-[#6F4E37] bg-white ring-2 ring-[#849753]/20'
            : 'border-[#6F4E37] bg-white hover:border-[#6F4E37] hover:shadow-md' }}">

                    <div class="flex items-center gap-2">
                        <p class="text-sm font-medium text-gray-500">
                            Today's Appointments
                        </p>
                    </div>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $todayAppointmentsCount }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ $now->format('F j, Y') }}
                    </p>
                </a>

                {{-- This Week's Appointments --}}
                <a href="{{ route('staff.dashboard', ['period' => 'week']) }}"
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] p-5 text-center shadow-sm transition
        {{ $appointmentPeriod === 'week'
            ? 'border-[#6F4E37] bg-white ring-2 ring-[#849753]/20'
            : 'border-[#6F4E37] bg-white hover:border-[#6F4E37] hover:shadow-md' }}">

                    <div class="flex items-center gap-2">
                        <p class="text-sm font-medium text-gray-500">
                            This Week's Appointments
                        </p>
                    </div>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $thisWeekAppointmentsCount }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ $calendarWeekStart->format('M d') }}
                        -
                        {{ $calendarWeekEnd->format('M d, Y') }}
                    </p>
                </a>

                {{-- Therapists Available --}}
                <div
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] bg-white p-5 text-center shadow-sm">

                    <p class="text-sm font-medium text-gray-500">
                        Therapists Available
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $availableTherapistsCount }}
                    </p>
                </div>

            </div>




            {{-- SCHEDULE --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-1">


                {{-- APPOINTMENTS TABLE --}}
                <section
                    class="flex h-130 min-h-0 min-w-0 flex-col overflow-hidden rounded-2xl border-4 border-[#849753] bg-white shadow-sm">

                    {{-- HEADER --}}
                    <div class="flex shrink-0 items-center justify-between border-b border-gray-100 px-5 py-4">

                        <div>
                            <h2 class="font-bold text-gray-900">
                                {{ $appointmentPeriod === 'week' ? "This Week's Appointments" : "Today's Appointments" }}
                            </h2>

                            <p class="mt-1 text-xs text-gray-500">
                                @if ($appointmentPeriod === 'week')
                                    All appointments from
                                    {{ $calendarWeekStart->format('F d') }}
                                    to
                                    {{ $calendarWeekEnd->format('F d, Y') }}
                                @else
                                    All appointments scheduled for
                                    {{ $now->format('F d, Y') }}
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-3">

                            <span class="rounded-full bg-[#849753]/10 px-3 py-1 text-xs font-semibold text-[#6F4E37]">
                                {{ $displayedAppointments->count() }} Appointments
                            </span>

                            <a href="{{ route('staff.transactions') }}"
                                class="text-sm font-semibold text-[#718343] hover:underline">
                                View all
                            </a>

                        </div>
                    </div>

                    {{-- EMPTY STATE --}}
                    @if ($displayedAppointments->isEmpty())

                        <div class="flex flex-1 flex-col items-center justify-center px-5 py-12 text-center">

                            <p class="font-semibold text-gray-800">
                                No
                                {{ $appointmentPeriod === 'week' ? 'appointments this week' : 'appointments today' }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                New appointments will appear here.
                            </p>

                        </div>
                    @else
                        {{-- TABLE --}}
                        <div class="min-h-0 flex-1 overflow-auto scrollbar-hide">

                            <table class="w-full min-w-275 text-left text-sm">

                                {{-- TABLE HEADER --}}
                                <thead
                                    class="sticky top-0 z-10 bg-[#F8F6F2] text-xs font-semibold uppercase tracking-wider text-gray-600">

                                    <tr>

                                        @if ($appointmentPeriod === 'week')
                                            <th class="whitespace-nowrap px-5 py-4 border-b-2 border-[#849753]">
                                                Date
                                            </th>
                                        @endif

                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Time</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Customer</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Service</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Therapist</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Appointment Status</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Payment Status</th>
                                        <th class="px-5 py-4 border-b-2 border-[#849753]">Payment Method</th>
                                        <th class="px-5 py-4 text-right border-b-2 border-[#849753]">Paid</th>
                                        <th class="px-5 py-4 text-right border-b-2 border-[#849753]">Balance</th>

                                    </tr>
                                </thead>

                                {{-- TABLE BODY --}}
                                <tbody class="divide-y divide-gray-100">

                                    @foreach ($displayedAppointments as $appointment)
                                        @php
                                            $totalAmount =
                                                (float) $appointment->service_price +
                                                (float) $appointment->addons_price;

                                            $amountPaid = (float) ($appointment->amount_paid ?? 0);

                                            $remainingBalance = max(0, $totalAmount - $amountPaid);

                                            $paymentStatus = $paymentStatusLabel($appointment->payment_status);
                                        @endphp

                                        <tr class="transition hover:bg-[#F8F6F2]/70">

                                            {{-- APPOINTMENT DATE (WEEKLY VIEW ONLY) --}}
                                            @if ($appointmentPeriod === 'week')
                                                <td class="whitespace-nowrap px-5 py-4 border-b-2 border-[#849753]">

                                                    <p class="font-semibold text-gray-800">
                                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                                    </p>

                                                    <p class="mt-1 text-xs text-gray-500">
                                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l') }}
                                                    </p>

                                                </td>
                                            @endif

                                            {{-- TIME --}}
                                            <td class="whitespace-nowrap px-5 py-4 border-b-2 border-[#849753]">

                                                <span class="font-semibold text-[#6F4E37]">
                                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                                </span>

                                                <span class="text-gray-400">-</span>

                                                <span class="font-semibold text-[#6F4E37]">
                                                    {{ \Carbon\Carbon::parse($appointment->appointment_end_time)->format('g:i A') }}
                                                </span>

                                            </td>

                                            {{-- CUSTOMER --}}
                                            <td class="px-5 py-4 border-b-2 border-[#849753]">

                                                <p class="font-semibold text-gray-900">
                                                    {{ $customerName($appointment) }}
                                                </p>

                                            </td>

                                            {{-- SERVICE --}}
                                            <td class="max-w-64 px-5 py-4 border-b-2 border-[#849753]">

                                                <p class="font-semibold text-gray-800">
                                                    {{ $appointment->service?->name ?? 'Service not specified' }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $appointment->service?->description ?? 'No description' }}
                                                </p>

                                            </td>

                                            {{-- THERAPIST --}}
                                            <td
                                                class="whitespace-nowrap px-5 py-4 text-gray-700 border-b-2 border-[#849753]">
                                                {{ $appointment->therapist?->name ?? 'Not assigned' }}
                                            </td>

                                            {{-- APPOINTMENT STATUS --}}
                                            <td class="whitespace-nowrap px-5 py-4 border-b-2 border-[#849753]">

                                                <span
                                                    class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses($appointment->status) }}">

                                                    {{ $statusLabel($appointment) }}

                                                </span>

                                            </td>

                                            {{-- PAYMENT STATUS --}}
                                            <td class="whitespace-nowrap px-5 py-4 border-b-2 border-[#849753]">

                                                <span
                                                    class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $paymentStatusClasses($appointment->payment_status) }}">

                                                    {{ $paymentStatus }}

                                                </span>

                                            </td>

                                            {{-- PAYMENT METHOD --}}
                                            <td
                                                class="whitespace-nowrap px-5 py-4 text-gray-700 border-b-2 border-[#849753]">

                                                <p class="font-medium">
                                                    {{ $paymentMethodLabel($appointment->payment_method) }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $paymentTypeLabel($appointment->payment_type) }}
                                                </p>

                                            </td>

                                            {{-- PAID --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-right border-b-2 border-[#849753]">

                                                <span class="font-semibold text-gray-800">
                                                    {{ $money($amountPaid) }}
                                                </span>

                                            </td>

                                            {{-- BALANCE --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-right border-b-2 border-[#849753]">

                                                <span
                                                    class="font-semibold {{ $remainingBalance > 0 ? 'text-red-600' : 'text-green-700' }}">

                                                    {{ $money($remainingBalance) }}

                                                </span>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </section>


            </div>


            {{-- + APPOINTMENT STATISTICS --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1fr_2.2fr]">
                {{-- APPOINTMENT STATISTICS --}}
                <section class="h-90 overflow-hidden rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm">
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Today's Appointment Statistics
                        </h2>
                    </div>

                    <div class="mt-5 space-y-4">
                        @foreach ($appointmentStatistics as $stat)
                            @php
                                $percentage =
                                    $todayAppointmentsCount > 0 ? ($stat['count'] / $todayAppointmentsCount) * 100 : 0;

                                $barColor = match ($stat['status']) {
                                    'confirm' => 'bg-green-600',
                                    'pending' => 'bg-amber-500',
                                    'rejected', 'failed' => 'bg-red-500',
                                    'cancelled', 'no show' => 'bg-gray-400',
                                    default => 'bg-[#849753]',
                                };
                            @endphp

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <span class="text-sm text-gray-600">
                                        {{ $stat['label'] }}
                                    </span>
                                    <span class="text-sm font-bold text-gray-900">
                                        {{ $stat['count'] }}
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full {{ $barColor }}"
                                        style="width: {{ $percentage }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>



                <section class="h-90 overflow-hidden rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm">

                    {{-- Header --}}
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="font-bold text-gray-900">
                                Weekly Assigned Therapists
                            </h2>

                            <p class="mt-1 text-xs text-gray-500">
                                Week {{ $currentWeekNumber }}
                                ({{ $currentWeekStart->format('M d') }}
                                - {{ $currentWeekEnd->format('M d, Y') }})
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full bg-[#849753]/10 px-3 py-1 text-xs font-semibold text-[#6F4E37]">
                            {{ $weeklyAssignedTherapists->count() }} Assigned
                        </span>
                    </div>

                    {{-- Status Counts --}}
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                            {{ $availableTherapistsCount }} Available
                        </span>

                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                            {{ $busyTherapistsCount }} Busy
                        </span>
                    </div>

                    {{-- Assigned Therapists --}}
                    @if ($weeklyAssignedTherapists->isEmpty())

                        <div class="flex h-48 flex-col items-center justify-center text-center">
                            <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                                <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 015.5-3.7M16 20v-2a4 4 0 00-8 0v2m8-11a4 4 0 11-8 0 4 4 0 018 0zm5 1a3 3 0 10-6 0m-9 0a3 3 0 10-6 0" />
                                </svg>
                            </div>

                            <p class="text-sm font-semibold text-gray-700">
                                No therapists assigned
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                There are no therapists scheduled for this week.
                            </p>
                        </div>
                    @else
                        {{-- Horizontal Therapist Cards --}}
                        <div class="mt-5 flex gap-4 overflow-x-auto overflow-y-hidden pb-3">

                            @foreach ($weeklyAssignedTherapists as $therapist)
                                @php
                                    $therapistStatusClasses = match ($therapist->dashboard_status) {
                                        'available' => 'bg-green-100 text-green-800',
                                        'busy' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp

                                <div
                                    class="flex w-48 min-w-48 shrink-0 flex-col items-center rounded-xl border-2 border-[#849753] bg-[#F8F6F2] p-4 text-center transition hover:border-[#849753]/40 hover:shadow-sm">

                                    {{-- Profile Image --}}
                                    @if ($therapist->image)
                                        <img src="{{ \Illuminate\Support\Str::startsWith($therapist->image, ['http://', 'https://'])
                                            ? $therapist->image
                                            : asset('storage/' . $therapist->image) }}"
                                            alt="{{ $therapist->name }}"
                                            class="h-16 w-16 rounded-full border-2 border-white object-cover shadow-sm">
                                    @else
                                        <div
                                            class="flex h-16 w-16 items-center justify-center rounded-full bg-[#849753]/15 text-xl font-bold text-[#6F4E37]">
                                            {{ strtoupper(substr($therapist->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    {{-- Name --}}
                                    <p class="mt-3 w-full truncate text-sm font-bold text-gray-900">
                                        {{ $therapist->name }}
                                    </p>

                                    {{-- Specialty --}}
                                    <p class="mt-1 w-full truncate text-xs text-gray-500">
                                        {{ $therapist->specialty ?? 'Massage Therapist' }}
                                    </p>

                                    {{-- Status --}}
                                    <span
                                        class="mt-3 rounded-full px-3 py-1 text-xs font-semibold {{ $therapistStatusClasses }}">
                                        {{ ucfirst($therapist->dashboard_status) }}
                                    </span>

                                </div>
                            @endforeach

                        </div>

                    @endif

                </section>


            </div>



        </div>
    </div>
@endsection
