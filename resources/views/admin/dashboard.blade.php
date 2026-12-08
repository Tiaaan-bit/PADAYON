@extends('layouts.admin')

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
                        Admin
                    </h1>

                    <p class="mt-1 text-sm text-gray-600">
                        Here's what's happening today at {{ $websiteSettings?->website_name ?? 'Padayon Massage Center' }}.
                    </p>
                </div>

            </div>

            {{-- SUMMARY CARDS --}}

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">


                {{-- Today's Appointments --}}
                <div
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] bg-white p-5 text-center shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Today's Appointments
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $todayAppointmentsCount }}
                    </p>
                </div>

                {{-- Pending Appointments --}}
                <div
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] bg-white p-5 text-center shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Pending Appointments
                    </p>

                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $pendingAppointmentsCount }}
                    </p>
                </div>

                {{-- Revenue Today --}}
                <div
                    class="flex flex-col items-center justify-center rounded-2xl border-4 border-[#849753] bg-white p-5 text-center shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Revenue Today
                    </p>

                    <p class="mt-3 text-2xl font-bold text-gray-900 sm:text-3xl">
                        {{ $money($todayRevenue) }}
                    </p>
                </div>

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



            {{-- REVENUE OVERVIEW + APPOINTMENT STATISTICS --}}
            <div class="grid grid-cols-1 items-stretch gap-6 xl:grid-cols-3">
                {{-- WEEKLY REVENUE --}}
                <section
                    class="h-90 overflow-hidden rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm xl:col-span-2">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="font-bold text-gray-900">
                                Revenue Overview This Week
                            </h2>
                        </div>

                        <div class="text-left sm:text-right">
                            <p class="text-xs text-gray-500">Weekly total</p>
                            <p class="text-xl font-bold text-[#6F4E37]">
                                {{ $money($weeklyRevenueTotal) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex h-48 items-end justify-around gap-3 border-b border-gray-200 pb-2 sm:gap-5">
                            @foreach ($weeklyRevenue as $day)
                                @php
                                    $barHeight =
                                        $day['amount'] > 0 ? max(8, ($day['amount'] / $weeklyRevenueMaximum) * 100) : 0;
                                @endphp

                                <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                                    <p class="text-center text-[10px] font-medium text-gray-600 sm:text-xs">
                                        {{ $day['amount'] > 0 ? $money($day['amount']) : '₱0' }}
                                    </p>

                                    <div class="flex h-full w-full items-end justify-center">
                                        <div class="w-full max-w-12 rounded-t-lg bg-[#6F4E37] transition"
                                            style="height: {{ $barHeight }}%;"
                                            title="{{ $day['date'] }}: {{ $money($day['amount']) }}"></div>
                                    </div>

                                    <p class="text-xs font-medium text-gray-500">
                                        {{ $day['label'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>


                {{-- APPOINTMENT STATISTICS --}}
                <section class="h-90 overflow-hidden rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm">
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Today's Appointment Statistics
                        </h2>
                    </div>

                    <div class="mt-3 space-y-2.5">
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


            </div>



            {{-- THERAPIST STATUS + POPULAR SERVICES --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                {{-- TODAY'S APPOINTMENTS --}}
                <section
                    class="flex h-130 min-h-0 min-w-0 flex-col overflow-hidden rounded-2xl border-4 border-[#849753] bg-white shadow-sm">

                    {{-- HEADER --}}
                    <div class="flex shrink-0 items-center justify-between border-b border-gray-100 px-4 py-3">
                        <h2 class="text-sm font-bold text-gray-900">
                            Today's Appointments
                        </h2>

                        <a href="{{ route('staff.transactions') }}"
                            class="text-xs font-semibold text-[#718343] hover:underline">
                            View all
                        </a>
                    </div>

                    @if ($todayAppointments->isEmpty())

                        <div class="px-4 py-8 text-center">
                            <p class="text-sm font-semibold text-gray-800">
                                No appointments today
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                New appointments will appear here.
                            </p>
                        </div>
                    @else
                        <div class="min-h-0 flex-1 divide-y divide-gray-100 overflow-y-auto scrollbar-hide">

                            @foreach ($todayAppointments as $appointment)
                                @php
                                    $totalAmount =
                                        (float) $appointment->service_price + (float) $appointment->addons_price;

                                    $amountPaid = (float) ($appointment->amount_paid ?? 0);

                                    $remainingBalance = max(0, $totalAmount - $amountPaid);

                                    $paymentStatus = $paymentStatusLabel($appointment->payment_status);
                                @endphp

                                <div class="flex flex-col gap-2.5 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">

                                    {{-- APPOINTMENT DETAILS --}}
                                    <div class="flex min-w-0 items-start gap-2.5  border-b-2 border-[#849753]">

                                        {{-- TIME --}}
                                        <div class="shrink-0 rounded-lg bg-[#F4EDDB] px-2 py-1.5 text-center">
                                            <p class="text-xs font-bold text-[#6F4E37]">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                            </p>
                                            <p class="text-[10px] text-[#6F4E37]">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_end_time)->format('g:i A') }}
                                            </p>
                                        </div>

                                        {{-- CUSTOMER --}}
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-gray-900">
                                                {{ $customerName($appointment) }}
                                            </p>

                                            <p class="mt-0.5 truncate text-xs text-gray-600">
                                                {{ $appointment->service?->name ?? 'Service not specified' }}
                                                - {{ $appointment->service?->description ?? 'Service not specified' }}
                                            </p>

                                            <p class="mt-0.5 truncate text-[11px] text-gray-500">
                                                Therapist:
                                                {{ $appointment->therapist?->name ?? 'Not assigned' }}
                                            </p>
                                        </div>

                                    </div>

                                    {{-- PAYMENT DETAILS --}}
                                    <div class="flex shrink-0 flex-col gap-1.5 text-xs sm:items-end ">

                                        {{-- STATUS BADGES --}}
                                        <div class="flex flex-wrap gap-1">
                                            <span
                                                class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusClasses($appointment->status) }}">
                                                {{ $statusLabel($appointment) }}
                                            </span>

                                            <span
                                                class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $paymentStatusClasses($appointment->payment_status) }}">
                                                {{ $paymentStatus }}
                                            </span>
                                        </div>

                                        {{-- PAYMENT METHOD --}}
                                        <p class="text-[11px] text-gray-500">
                                            {{ $paymentMethodLabel($appointment->payment_method) }}
                                            - {{ $paymentTypeLabel($appointment->payment_type) }}
                                        </p>

                                        {{-- PAYMENT AMOUNTS --}}
                                        <div class="flex flex-wrap gap-x-3 gap-y-1 sm:justify-end">

                                            <p class="text-gray-600">
                                                Paid:
                                                <span class="font-semibold text-gray-800">
                                                    {{ $money($amountPaid) }}
                                                </span>
                                            </p>

                                            <p class="text-gray-600">
                                                Balance:
                                                <span
                                                    class="font-semibold {{ $remainingBalance > 0 ? 'text-red-600' : 'text-green-700' }}">
                                                    {{ $money($remainingBalance) }}
                                                </span>
                                            </p>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    @endif

                </section>



                <section class="rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm">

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
                        <div class="mt-5 flex flex-col gap-3">
                            @foreach ($weeklyAssignedTherapists as $therapist)
                                @php
                                    $therapistStatusClasses = match ($therapist->dashboard_status) {
                                        'available' => 'bg-green-100 text-green-800',
                                        'busy' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp

                                <div
                                    class="flex items-center gap-3 rounded-xl border border-gray-100 bg-[#F8F6F2] p-3 transition hover:border-[#849753]/40 hover:shadow-sm">

                                    {{-- Profile Image --}}
                                    @if ($therapist->image)
                                        <img src="{{ \Illuminate\Support\Str::startsWith($therapist->image, ['http://', 'https://'])
                                            ? $therapist->image
                                            : asset('storage/' . $therapist->image) }}"
                                            alt="{{ $therapist->name }}"
                                            class="h-12 w-12 shrink-0 rounded-full border-2 border-white object-cover shadow-sm">
                                    @else
                                        <div
                                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#849753]/15 text-lg font-bold text-[#6F4E37]">
                                            {{ strtoupper(substr($therapist->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    {{-- Therapist Information --}}
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-gray-900">
                                            {{ $therapist->name }}
                                        </p>

                                        <p class="mt-0.5 truncate text-xs text-gray-500">
                                            {{ $therapist->specialty ?? 'Massage Therapist' }}
                                        </p>
                                    </div>

                                    {{-- Status --}}
                                    <span
                                        class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $therapistStatusClasses }}">
                                        {{ ucfirst($therapist->dashboard_status) }}
                                    </span>

                                </div>
                            @endforeach

                        </div>

                    @endif

                </section>

                {{-- POPULAR SERVICES --}}
                <section class="rounded-2xl border-4 border-[#849753] bg-white p-5 shadow-sm">

                    <div>
                        <h2 class="font-bold text-gray-900">
                            Popular Services Today
                        </h2>
                    </div>

                    @if ($popularServices->where('appointments_count', '>', 0)->isEmpty())

                        <p class="py-10 text-center text-sm text-gray-500">
                            No services found.
                        </p>
                    @else
                        @php
                            $popularServices = $popularServices->where('appointments_count', '>', 0);

                            $chartColors = [
                                '#FF6384',
                                '#36A2EB',
                                '#FFCE56',
                                '#4BC0C0',
                                '#9966FF',
                                '#FF9F40',
                                '#8AC926',
                                '#1982C4',
                                '#F15BB5',
                                '#00BBF9',
                                '#9B5DE5',
                                '#00F5D4',
                            ];
                        @endphp

                        {{-- PIE CHART --}}
                        <div class="mt-5 flex flex-col items-center">
                            <div class="relative w-full max-w-[320px]">
                                <canvas id="popularServicesChart"></canvas>
                            </div>
                        </div>

                        {{-- COMPACT SERVICE LEGEND --}}
                        <div class="mt-4 space-y-2">

                            @foreach ($popularServices as $index => $service)
                                @if ($service->appointments_count > 0)
                                    <div class="flex items-center gap-2">

                                        <span class="h-4 w-1 shrink-0 rounded-full"
                                            style="background-color: {{ $chartColors[$index % count($chartColors)] }}">
                                        </span>

                                        <span class="truncate text-xs text-gray-700">
                                            {{ $service->name }} - {{ $service->description }}
                                        </span>

                                    </div>
                                @endif
                            @endforeach

                        </div>

                    @endif

                </section>

                @push('scripts')
                    @if ($popularServices->isNotEmpty())
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const canvas = document.getElementById('popularServicesChart');

                                if (!canvas) return;

                                const services = @json($popularServices->values());

                                new Chart(canvas, {
                                    type: 'pie',

                                    data: {
                                        labels: services.map(service =>
                                            `${service.name} - ${service.description}`
                                        ),

                                        datasets: [{
                                            data: services.map(service => service.appointments_count),

                                            backgroundColor: [
                                                '#FF6384',
                                                '#36A2EB',
                                                '#FFCE56',
                                                '#4BC0C0',
                                                '#9966FF',
                                                '#FF9F40',
                                                '#8AC926',
                                                '#1982C4',
                                                '#F15BB5',
                                                '#00BBF9',
                                                '#9B5DE5',
                                                '#00F5D4'
                                            ],

                                            borderColor: '#FFFFFF',
                                            borderWidth: 3,
                                            hoverOffset: 8
                                        }]
                                    },

                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: true,

                                        plugins: {
                                            legend: {
                                                display: false
                                            },

                                            tooltip: {
                                                callbacks: {
                                                    label: function(context) {
                                                        const total = context.dataset.data.reduce(
                                                            (sum, value) => sum + Number(value), 0
                                                        );

                                                        const percentage = total > 0 ?
                                                            ((context.raw / total) * 100).toFixed(1) :
                                                            0;

                                                        return ` ${context.label}: ${context.raw} bookings (${percentage}%)`;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                });
                            });
                        </script>
                    @endif
                @endpush
            </div>
        </div>
    </div>
@endsection
