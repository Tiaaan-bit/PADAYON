@extends('layouts.admin')

@section('title', 'Padayon Massage Center - Appointments')

@php
    use App\Enums\Admin\Appointment\AppointmentStatus;
@endphp

@section('content')

    <div class="min-h-screen flex flex-col">

        <div class="flex-1 p-4 sm:p-6">

            {{-- ====================================================== --}}
            {{-- PAGE HEADER --}}
            {{-- ====================================================== --}}


            <div class="mb-6">


                <a href="{{ route('admin.appointments') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    Manage Appointments
                </a>

                <a href="{{ route('admin.transactions') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    Manage Transactions
                </a>

                <a href="{{ route('admin.therapistappointments') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    Therapist Appointments
                </a>

                <a href="{{ route('admin.appointments.archived') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    Archived Appointments
                </a>

                <a href="{{ route('admin.quick-book') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                    Quick Book
                </a>

            </div>

            <div class="mb-6">

                <h1 class="text-2xl font-bold text-gray-800">
                    Manage Appointments
                </h1>


            </div>


            {{-- ====================================================== --}}
            {{-- STATISTICS --}}
            {{-- ====================================================== --}}

            <div class="flex flex-wrap items-center gap-4 mb-8">

                {{-- Total Appointments --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalAppointments }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            Total Appointments
                        </p>

                    </div>

                </div>


                {{-- Confirmed --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalConfirmed }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            Confirmed
                        </p>

                    </div>

                </div>


                {{-- Rejected --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalRejected }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            Rejected
                        </p>

                    </div>

                </div>


                {{-- Pending --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalPending }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            Pending
                        </p>

                    </div>

                </div>


                {{-- Cancelled --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalCancelled ?? 0 }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            Cancelled
                        </p>

                    </div>

                </div>


                {{-- No Show --}}

                <div
                    class="bg-white rounded-xl border-4 border-[#849753]
                    shadow-sm p-4 sm:p-5 flex-1 min-w-35">

                    <div class="text-center">

                        <p class="text-xl sm:text-2xl font-bold text-gray-800">
                            {{ $totalNoShow ?? 0 }}
                        </p>

                        <p class="text-xs text-gray-400 font-medium mt-0.5">
                            No Show
                        </p>

                    </div>

                </div>

            </div>


            {{-- ====================================================== --}}
            {{-- FILTERS --}}
            {{-- ====================================================== --}}


            <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 mb-6">

                <form method="GET" action="{{ route('admin.appointments') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    {{-- Appointment Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Appointment Date
                        </label>

                        <input type="date" name="appointment_date" value="{{ request('appointment_date') }}"
                            onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status
                        </label>

                        <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Status</option>

                            <option value="{{ AppointmentStatus::PENDING->value }}"
                                {{ request('status') === AppointmentStatus::PENDING->value ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="{{ AppointmentStatus::CONFIRMED->value }}"
                                {{ request('status') === AppointmentStatus::CONFIRMED->value ? 'selected' : '' }}>
                                Confirmed
                            </option>

                            <option value="{{ AppointmentStatus::REJECTED->value }}"
                                {{ request('status') === AppointmentStatus::REJECTED->value ? 'selected' : '' }}>
                                Rejected
                            </option>

                            <option value="{{ AppointmentStatus::CANCELLED->value }}"
                                {{ request('status') === AppointmentStatus::CANCELLED->value ? 'selected' : '' }}>
                                Cancelled
                            </option>

                            <option value="{{ AppointmentStatus::NO_SHOW->value }}"
                                {{ request('status') === AppointmentStatus::NO_SHOW->value ? 'selected' : '' }}>
                                No Show
                            </option>
                            <option value="{{ AppointmentStatus::COMPLETED->value }}"
                                {{ request('status') === AppointmentStatus::COMPLETED->value ? 'selected' : '' }}>
                                Completed
                            </option>

                        </select>
                    </div>

                    {{-- Service --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Service
                        </label>

                        <select name="service" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Services</option>

                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ request('service') == $service->id ? 'selected' : '' }}>

                                    {{ $service->name }}
                                    -
                                    {{ \Illuminate\Support\Str::limit($service->description ?? 'No description', 40) }}
                                    -
                                    {{ $service->duration_minutes ?? 'N/A' }} mins

                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Reset --}}
                    <div class="flex items-end">
                        <a href="{{ route('admin.appointments') }}"
                            class="rounded-lg border border-gray-300 px-6 py-2 text-sm text-white bg-[#849753] hover:bg-[#6F4E37] text-center w-full">
                            Reset
                        </a>
                    </div>

                </form>

            </div>



            {{-- ====================================================== --}}
            {{-- APPOINTMENT TABLE --}}
            {{-- ====================================================== --}}

            <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm overflow-hidden">

                @if ($appointments->isEmpty())

                    <div class="py-16 text-center text-gray-400">

                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">

                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                        </svg>

                        <p class="text-sm">
                            No appointments found.
                        </p>

                    </div>
                @else
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>

                                <tr class="bg-gray-50 text-left">

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        ID
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Customer
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Service Details
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Add-on Details
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Condition
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Therapist
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Appointment Time
                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Appointment Status

                                    </th>

                                    <th
                                        class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-gray-100">

                                @forelse($appointments as $appointment)
                                    {{-- ================================================= --}}
                                    {{-- CLICKABLE APPOINTMENT ROW --}}
                                    {{-- ================================================= --}}

                                    <tr class="appointment-row hover:bg-gray-50
                                        transition align-top cursor-pointer"
                                        onclick="openAppointmentModal(this)" data-id="{{ $appointment->id }}"
                                        data-user-name="{{ $appointment->walkInCustomer?->name ?? ($appointment->user?->name ?? 'N/A') }}"
                                        data-user-email="{{ $appointment->walkInCustomer?->email ?? ($appointment->user?->email ?? 'Walk In Customer') }}"
                                        data-service-name="{{ $appointment->service->name ?? 'N/A' }}"
                                        data-service-description="{{ $appointment->service->description ?? 'N/A' }}"
                                        data-service-duration="{{ $appointment->service->duration_minutes ?? 'N/A' }}"
                                        data-service-price="{{ number_format($appointment->service->price ?? 0, 2) }}"
                                        data-level="{{ $appointment->level instanceof \BackedEnum ? $appointment->level->value : $appointment->level ?? 'N/A' }}"
                                        data-addon-name="{{ $appointment->addOn->name ?? 'None' }}"
                                        data-addon-duration="{{ $appointment->addOn ? $appointment->addOn->duration_minutes . ' mins' : 'No add-on selected' }}"
                                        data-addon-price="{{ number_format($appointment->addons_price ?? 0, 2) }}"
                                        data-previous-operations="{{ $appointment->has_previous_operations ?? 'N/A' }}"
                                        data-body-problem="{{ $appointment->body_problem ?? 'N/A' }}"
                                        data-therapist="{{ $appointment->therapist->name ?? 'N/A' }}"
                                        data-date="{{ $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : 'N/A' }}"
                                        data-time-start="{{ $appointment->appointment_time
                                            ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                            : 'N/A' }}"
                                        data-time-end="{{ $appointment->appointment_end_time
                                            ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
                                            : 'N/A' }}"
                                        data-status="{{ $appointment->status?->value ?? 'N/A' }}"
                                        data-payment-method="{{ $appointment->payment_method ?? 'N/A' }}"
                                        data-payment-type="{{ $appointment->payment_type ?? 'N/A' }}"
                                        data-payment-amount="{{ number_format($appointment->payment_amount ?? 0, 2) }}"
                                        data-amount-paid="{{ number_format($appointment->amount_paid ?? 0, 2) }}"
                                        data-payment-status="{{ $appointment->payment_status ?? 'unpaid' }}"
                                        data-payment-reference="{{ $appointment->paymongo_reference_number ?? 'N/A' }}"
                                        data-payment-id="{{ $appointment->paymongo_payment_id ?? 'N/A' }}"
                                        data-payment-date="{{ $appointment->paid_at ? $appointment->paid_at->timezone('Asia/Manila')->format('Y-m-d h:i A') : 'N/A' }}">


                                        {{-- ID --}}

                                        <td class="px-5 py-4 text-gray-600 whitespace-nowrap border-b-2 border-[#849753]">

                                            {{ $appointment->id }}

                                        </td>


                                        {{-- USER --}}

                                        <td class="px-5 py-4 border-b-2 border-[#849753]">

                                            <div class="flex items-center gap-3">
                                                <div>

                                                    <p
                                                        class="font-semibold
                                                        text-gray-800 whitespace-nowrap">

                                                        {{ $appointment->walkInCustomer?->name ?? ($appointment->user?->name ?? 'N/A') }}

                                                    </p>

                                                    <p class="text-xs text-gray-400">

                                                        {{ $appointment->user->email ?? 'Walk In Customer' }}

                                                    </p>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- SERVICE --}}

                                        <td class="px-5 py-4 text-gray-600 border-b-2 border-[#849753]">

                                            <div class="space-y-1">

                                                <p class="font-semibold text-gray-800">

                                                    {{ $appointment->service->name ?? 'N/A' }}

                                                </p>

                                                <p class="text-xs text-gray-500">

                                                    {{ $appointment->service->description ?? 'N/A' }}

                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    {{ $appointment->service->duration_minutes ?? 'N/A' }}
                                                    Minutes
                                                </p>

                                                <p
                                                    class="text-xs font-medium
                                                    text-gray-500 capitalize">
                                                    {{ $appointment->level ?? 'N/A' }}
                                                </p>

                                            </div>

                                        </td>


                                        {{-- ADD-ON --}}

                                        <td class="px-5 py-4 text-gray-600 border-b-2 border-[#849753]">

                                            <div class="space-y-1">

                                                <p class="font-semibold text-gray-800">

                                                    {{ $appointment->addOn->name ?? 'None' }}

                                                </p>

                                                <p class="text-xs text-gray-500">

                                                    {{ $appointment->addOn ? $appointment->addOn->duration_minutes . ' mins' : 'No add-on selected' }}

                                                </p>


                                            </div>

                                        </td>


                                        {{-- CONDITION --}}

                                        <td class="px-5 py-4 text-gray-600 border-b-2 border-[#849753]">

                                            <div class="space-y-1">

                                                <p
                                                    class="text-xs font-semibold
                                                    text-gray-500 uppercase
                                                    tracking-wide">
                                                    Previous Operations
                                                </p>

                                                <p class="text-sm capitalize text-gray-800">

                                                    {{ $appointment->has_previous_operations ?? 'N/A' }}

                                                </p>

                                                <p
                                                    class="text-xs font-semibold
                                                    text-gray-500 uppercase
                                                    tracking-wide mt-2">
                                                    Body Problem
                                                </p>

                                                <p class="text-sm text-gray-700">

                                                    {{ \Illuminate\Support\Str::limit($appointment->body_problem ?? 'N/A', 60) }}

                                                </p>

                                            </div>

                                        </td>


                                        {{-- THERAPIST --}}
                                        <td class="px-5 py-4 text-gray-600 whitespace-nowrap border-b-2 border-[#849753]"
                                            onclick="event.stopPropagation()">

                                            <div class="space-y-2">

                                                <p class="font-semibold text-gray-800">
                                                    {{ $appointment->therapist?->name ?? 'N/A' }}
                                                </p>

                                                {{-- CUSTOMER HAS NOT YET SELECTED A THERAPIST --}}
                                                @if ($appointment->therapist_change_status === 'pending')
                                                    <span
                                                        class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                        Awaiting Customer
                                                    </span>

                                                    {{-- CUSTOMER SUCCESSFULLY CHANGED THERAPIST --}}
                                                @elseif ($appointment->therapist_change_status === 'completed')
                                                    <button type="button" onclick="openTherapistChangeDetails(this)"
                                                        data-appointment-id="{{ $appointment->id }}"
                                                        data-therapist="{{ $appointment->therapist?->name ?? 'N/A' }}"
                                                        data-reason="{{ $appointment->therapist_change_reason }}"
                                                        data-requested="{{ $appointment->therapist_change_requested_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? 'N/A' }}"
                                                        data-responded="{{ $appointment->therapist_change_responded_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? 'N/A' }}"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 transition hover:bg-green-100">

                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>

                                                        Therapist Changed

                                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M9 5l7 7-7 7" />
                                                        </svg>

                                                    </button>

                                                    {{-- STAFF CAN REQUEST A CHANGE --}}
                                                @elseif (
                                                    $appointment->user_id &&
                                                        in_array($appointment->status, [AppointmentStatus::PENDING, AppointmentStatus::CONFIRMED], true))
                                                    <button type="button" data-appointment-id="{{ $appointment->id }}"
                                                        data-therapist="{{ $appointment->therapist?->name ?? 'N/A' }}"
                                                        data-action="{{ route('admin.appointments.therapist-change.request', $appointment->id) }}"
                                                        onclick="openTherapistChangeModal(this)"
                                                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#F4EDDB] px-3 py-1.5 text-xs font-semibold text-[#6F4E37] transition hover:bg-[#D6BB9E]">

                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-1.7-3z" />
                                                        </svg>

                                                        Change Therapist
                                                    </button>
                                                @endif

                                            </div>
                                        </td>




                                        {{-- APPOINTMENT TIME --}}

                                        <td
                                            class="px-5 py-4 text-gray-600
                                            whitespace-nowrap border-b-2 border-[#849753]">

                                            <div class="space-y-1">

                                                <p class="text-sm font-semibold text-gray-800">

                                                    {{ $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : 'N/A' }}

                                                </p>

                                                <p class="text-xs text-gray-500">

                                                    {{ $appointment->appointment_time
                                                        ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                                        : 'N/A' }}

                                                    -

                                                    {{ $appointment->appointment_end_time
                                                        ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
                                                        : 'N/A' }}

                                                </p>

                                            </div>

                                        </td>


                                        {{-- ================================================= --}}
                                        {{-- STATUS --}}
                                        {{-- ================================================= --}}

                                        <td class="px-5 py-4 border-b-2 border-[#849753]">
                                            @if ($appointment->status === AppointmentStatus::CONFIRMED)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-green-50
                                                    border border-green-200
                                                    text-green-700 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                        bg-green-500"></span>

                                                    Confirmed

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::REJECTED)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                            px-2.5 py-1 bg-gray-100
                                            border border-gray-200
                                            text-gray-600 text-xs
                                            font-semibold rounded-full
                                            whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                bg-gray-500"></span>

                                                    Rejected

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::PENDING)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-yellow-50
                                                    border border-yellow-200
                                                    text-yellow-700 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                        bg-yellow-400"></span>

                                                    Pending

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::CANCELLED)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-gray-100
                                                    border border-gray-200
                                                    text-gray-600 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                        bg-gray-500"></span>

                                                    Cancelled

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::NO_SHOW)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-gray-100
                                                    border border-gray-200
                                                    text-gray-600 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                        bg-gray-500"></span>

                                                    No Show

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::FAILED)
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-gray-100
                                                    border border-gray-200
                                                    text-gray-600 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full
                                                        bg-gray-500"></span>

                                                    Failed

                                                </span>
                                            @elseif ($appointment->status === AppointmentStatus::COMPLETED)
                                                <span
                                                    class="inline-flex items-center gap-1.5
        px-2.5 py-1 bg-green-50
        border border-green-200
        text-green-700 text-xs
        font-semibold rounded-full whitespace-nowrap">

                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>

                                                    Completed
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5
                                                    px-2.5 py-1 bg-gray-100
                                                    border border-gray-200
                                                    text-gray-500 text-xs
                                                    font-semibold rounded-full
                                                    whitespace-nowrap">

                                                    {{ $appointment->status?->value ?? 'N/A' }}

                                                </span>
                                            @endif

                                        </td>


                                        {{-- ================================================= --}}
                                        {{-- ACTION --}}
                                        {{-- ================================================= --}}





                                        <td class="px-5 py-4 border-b-2 border-[#849753]"
                                            onclick="event.stopPropagation()">



                                            @php
                                                $isPendingBranch =
                                                    $appointment->status === AppointmentStatus::PENDING &&
                                                    $appointment->payment_method === 'branch';

                                                $isConfirmed = $appointment->status === AppointmentStatus::CONFIRMED;

                                                $canUpdateStatus = $isPendingBranch || $isConfirmed;

                                                $availableStatusOptions = [];

                                                if ($isPendingBranch) {
                                                    $availableStatusOptions = [
                                                        AppointmentStatus::CONFIRMED,
                                                        AppointmentStatus::REJECTED,
                                                        AppointmentStatus::CANCELLED,
                                                        AppointmentStatus::NO_SHOW,
                                                    ];
                                                } elseif ($isConfirmed) {
                                                    $availableStatusOptions = [
                                                        AppointmentStatus::NO_SHOW,
                                                        AppointmentStatus::COMPLETED,
                                                        AppointmentStatus::CANCELLED,
                                                    ];
                                                }
                                            @endphp


                                            <div x-data="{
                                                showOptions: false,
                                                showConfirm: false,
                                                loading: false,
                                                selectedStatus: '',
                                                selectedLabel: '',
                                            
                                                showArchiveConfirm: false,
                                                archiveLoading: false,
                                            
                                                openConfirm(status, label) {
                                                    this.selectedStatus = status;
                                                    this.selectedLabel = label;
                                                    this.showOptions = false;
                                                    this.showConfirm = true;
                                                },
                                            
                                                submitStatus() {
                                                    if (this.loading) return;
                                            
                                                    this.loading = true;
                                                    this.$refs.statusForm.submit();
                                                },
                                            
                                                submitArchive() {
                                                    if (this.archiveLoading) return;
                                            
                                                    this.archiveLoading = true;
                                                    this.$refs.archiveForm.submit();
                                                }
                                            }" class="relative w-full max-w-35">

                                                @if ($canUpdateStatus)
                                                    {{-- UPDATE BUTTON --}}
                                                    <button type="button" @click="showOptions = !showOptions"
                                                        class="w-full rounded-lg bg-[#849753] px-4 py-2 text-sm text-white hover:bg-[#6F4E37] transition">
                                                        Update
                                                    </button>

                                                    {{-- STATUS OPTIONS --}}
                                                    <div x-cloak x-show="showOptions" @click.outside="showOptions = false"
                                                        x-transition
                                                        class="absolute right-0 top-full z-50 mt-2 w-44 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">

                                                        @foreach ($availableStatusOptions as $statusOption)
                                                            @php
                                                                $label = match ($statusOption) {
                                                                    AppointmentStatus::CONFIRMED => 'Confirm',
                                                                    AppointmentStatus::REJECTED => 'Reject',
                                                                    AppointmentStatus::CANCELLED => 'Cancel',
                                                                    AppointmentStatus::NO_SHOW => 'No Show',
                                                                    AppointmentStatus::COMPLETED => 'Complete',
                                                                    default => $statusOption->value,
                                                                };
                                                            @endphp

                                                            <button type="button"
                                                                @click="openConfirm('{{ $statusOption->value }}', '{{ $label }}')"
                                                                class="w-full rounded-lg px-3 py-2 text-left text-sm text-gray-700 hover:bg-[#F4EDDB] hover:text-[#6F4E37] transition">
                                                                {{ $label }}
                                                            </button>
                                                        @endforeach

                                                    </div>

                                                    {{-- HIDDEN STATUS FORM --}}
                                                    <form x-ref="statusForm"
                                                        action="{{ route('admin.appointments.updateStatus', $appointment->id) }}"
                                                        method="POST" class="hidden">
                                                        @csrf
                                                        @method('PUT')

                                                        <input type="hidden" name="status" :value="selectedStatus">
                                                    </form>

                                                    {{-- CONFIRMATION MODAL --}}
                                                    <div x-cloak x-show="showConfirm" x-transition.opacity
                                                        class="fixed inset-0 z-100 flex items-center justify-center bg-black/50 p-4">
                                                        <div @click.outside="if (!loading) showConfirm = false"
                                                            x-transition.scale
                                                            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                                                            {{-- NORMAL CONFIRMATION CONTENT --}}
                                                            <div x-show="!loading">

                                                                {{-- ICON --}}
                                                                <div
                                                                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#F4EDDB]">

                                                                    <svg class="h-7 w-7 text-[#849753]" fill="none"
                                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                                                                    </svg>

                                                                </div>

                                                                {{-- TITLE --}}
                                                                <h3 class="text-center text-lg font-bold text-gray-800">
                                                                    Confirm Status Change
                                                                </h3>

                                                                {{-- DESCRIPTION --}}
                                                                <p class="mt-2 text-center text-sm text-gray-500">
                                                                    Are you sure you want to change this appointment status
                                                                    to
                                                                    <span class="font-semibold text-[#849753]"
                                                                        x-text="selectedLabel"></span>?
                                                                </p>

                                                                <p class="mt-2 text-center text-xs text-gray-400">
                                                                    This action will update the appointment record.
                                                                </p>

                                                                {{-- ACTION BUTTONS --}}
                                                                <div class="mt-6 flex gap-3">

                                                                    <button type="button" @click="showConfirm = false"
                                                                        class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
                                                                        Cancel
                                                                    </button>

                                                                    <button type="button" @click="submitStatus()"
                                                                        class="flex-1 rounded-lg bg-[#849753] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#6F4E37] transition">
                                                                        Confirm
                                                                    </button>

                                                                </div>

                                                            </div>

                                                            {{-- LOADING CONTENT INSIDE THE SAME MODAL --}}
                                                            <div x-cloak x-show="loading" x-transition.opacity
                                                                class="py-5 text-center">

                                                                {{-- SPINNER --}}
                                                                <div
                                                                    class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-t-[#849753]">
                                                                </div>

                                                                {{-- LOADING TITLE --}}
                                                                <h3 class="mt-5 text-base font-bold text-gray-800">
                                                                    Updating Appointment
                                                                </h3>

                                                                {{-- LOADING DESCRIPTION --}}
                                                                <p class="mt-2 text-sm text-gray-500">
                                                                    Please wait while we update the status...
                                                                </p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @else
                                                    {{-- CURRENT STATUS --}}
                                                    <button type="button" disabled
                                                        class="w-full cursor-not-allowed rounded-lg bg-gray-300 px-4 py-2 text-sm text-gray-600">
                                                        {{ match ($appointment->status) {
                                                            AppointmentStatus::PENDING => 'Pending',
                                                            AppointmentStatus::CONFIRMED => 'Confirmed',
                                                            AppointmentStatus::REJECTED => 'Rejected',
                                                            AppointmentStatus::CANCELLED => 'Cancelled',
                                                            AppointmentStatus::NO_SHOW => 'No Show',
                                                            AppointmentStatus::FAILED => 'Failed',
                                                            AppointmentStatus::COMPLETED => 'Completed',
                                                        } }}
                                                    </button>
                                                @endif

                                                {{-- ================================================= --}}
                                                {{-- ARCHIVE APPOINTMENT --}}
                                                {{-- ================================================= --}}

                                                @if ($appointment->isArchivable())
                                                    <button type="button" @click="showArchiveConfirm = true"
                                                        class="mt-2 flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-100">

                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3" />
                                                        </svg>

                                                        Archive
                                                    </button>

                                                    {{-- HIDDEN ARCHIVE FORM --}}
                                                    <form x-ref="archiveForm"
                                                        action="{{ route('admin.appointments.archive', $appointment->id) }}"
                                                        method="POST" class="hidden">

                                                        @csrf
                                                        @method('PATCH')

                                                    </form>

                                                    {{-- ARCHIVE CONFIRMATION MODAL --}}
                                                    <div x-cloak x-show="showArchiveConfirm" x-transition.opacity
                                                        class="fixed inset-0 z-120 flex items-center justify-center bg-black/50 p-4">

                                                        <div @click.outside="if (!archiveLoading) showArchiveConfirm = false"
                                                            x-transition.scale
                                                            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                                                            {{-- NORMAL CONTENT --}}
                                                            <div x-show="!archiveLoading">

                                                                <div
                                                                    class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-50">

                                                                    <svg class="h-7 w-7 text-red-500" fill="none"
                                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3" />
                                                                    </svg>

                                                                </div>

                                                                <h3 class="text-center text-lg font-bold text-gray-800">
                                                                    Archive Appointment?
                                                                </h3>

                                                                <p class="mt-2 text-center text-sm text-gray-500">
                                                                    Are you sure you want to archive appointment
                                                                    <span class="font-semibold text-gray-800">
                                                                        #{{ $appointment->id }}
                                                                    </span>?
                                                                </p>

                                                                <p class="mt-2 text-center text-xs text-gray-400">
                                                                    This appointment will disappear from the active
                                                                    appointment
                                                                    listings but its historical records will be preserved.
                                                                </p>

                                                                <div class="mt-6 flex gap-3">

                                                                    <button type="button"
                                                                        @click="showArchiveConfirm = false"
                                                                        class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                                                                        Cancel
                                                                    </button>

                                                                    <button type="button" @click="submitArchive()"
                                                                        class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                                                                        Archive Appointment
                                                                    </button>

                                                                </div>

                                                            </div>

                                                            {{-- LOADING CONTENT --}}
                                                            <div x-cloak x-show="archiveLoading" x-transition.opacity
                                                                class="py-5 text-center">

                                                                <div
                                                                    class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-t-red-600">
                                                                </div>

                                                                <h3 class="mt-5 text-base font-bold text-gray-800">
                                                                    Archiving Appointment
                                                                </h3>

                                                                <p class="mt-2 text-sm text-gray-500">
                                                                    Please wait while we archive this appointment...
                                                                </p>

                                                            </div>

                                                        </div>

                                                    </div>
                                                @endif

                                            </div>

                                        </td>




                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="9"
                                            class="px-5 py-10 text-center
                                            text-gray-400">

                                            No appointments found.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- ====================================================== --}}
                    {{-- PAGINATION --}}
                    {{-- ====================================================== --}}

                    @if ($appointments->hasPages())
                        <div class="px-5 py-4 border-t border-gray-100 pagination">

                            {{ $appointments->links() }}

                        </div>
                    @endif

                @endif

            </div>

        </div>

    </div>


    {{-- ================================================================ --}}
    {{-- APPOINTMENT DETAILS MODAL --}}
    {{-- ================================================================ --}}

    <div id="appointmentModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true"
        aria-labelledby="appointmentModalTitle">

        {{-- Dark Overlay --}}

        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeAppointmentModal()"></div>


        {{-- Modal Position --}}

        <div class="relative min-h-screen flex items-center justify-center p-4">

            {{-- Modal Box --}}

            <div class="relative w-full max-w-3xl bg-white rounded-2xl
                shadow-2xl max-h-[90vh] overflow-y-auto"
                onclick="event.stopPropagation()">

                {{-- Modal Header --}}

                <div class="sticky top-0 bg-white z-10 px-6 py-5
                    border-b border-gray-100">

                    <div class="flex items-start justify-between">

                        <div>

                            <p
                                class="text-xs font-semibold text-[#849753]
                                uppercase tracking-wide">
                                Appointment Details
                            </p>

                            <h2 id="appointmentModalTitle" class="text-2xl font-bold text-gray-800 mt-1">
                                Appointment #--
                            </h2>

                        </div>


                        <button type="button" onclick="closeAppointmentModal()"
                            class="text-gray-400 hover:text-gray-700
                            text-3xl font-bold leading-none ml-4"
                            aria-label="Close">

                            &times;

                        </button>

                    </div>

                </div>


                {{-- Modal Content --}}

                <div class="p-6 space-y-6">


                    {{-- CUSTOMER INFORMATION --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Customer Information
                        </h3>

                        <div class="bg-gray-50 rounded-xl p-4">

                            <div class="flex items-center gap-4">


                                <div>

                                    <p id="modalUserName" class="font-bold text-gray-800">
                                        N/A
                                    </p>

                                    <p id="modalUserEmail" class="text-sm text-gray-500">
                                        N/A
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- APPOINTMENT INFORMATION --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Appointment Information
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                            {{-- Date --}}

                            <div class="bg-gray-50 rounded-xl p-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Appointment Date
                                </p>

                                <p id="modalDate" class="mt-1 font-semibold text-gray-800">
                                    N/A
                                </p>

                            </div>


                            {{-- Time --}}

                            <div class="bg-gray-50 rounded-xl p-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Appointment Time
                                </p>

                                <p id="modalTime" class="mt-1 font-semibold text-gray-800">
                                    N/A
                                </p>

                            </div>


                            {{-- Therapist --}}

                            <div class="bg-gray-50 rounded-xl p-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Therapist
                                </p>

                                <p id="modalTherapist" class="mt-1 font-semibold text-gray-800">
                                    N/A
                                </p>

                            </div>


                            {{-- Status --}}

                            <div class="bg-gray-50 rounded-xl p-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Appointment Status
                                </p>

                                <p id="modalStatus" class="mt-1 font-semibold text-gray-800">
                                    N/A
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- SERVICE INFORMATION --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Service Information
                        </h3>

                        <div class="bg-gray-50 rounded-xl p-4 space-y-3">

                            <div>

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Service
                                </p>

                                <p id="modalServiceName" class="mt-1 font-semibold text-gray-800">
                                    N/A
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Description
                                </p>

                                <p id="modalServiceDescription" class="mt-1 text-sm text-gray-600">
                                    N/A
                                </p>

                            </div>


                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Duration
                                    </p>

                                    <p id="modalServiceDuration" class="mt-1 font-semibold text-gray-800">
                                        N/A
                                    </p>

                                </div>


                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Price
                                    </p>

                                    <p id="modalServicePrice" class="mt-1 font-semibold text-gray-800">
                                        ₱0.00
                                    </p>

                                </div>


                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Level
                                    </p>

                                    <p id="modalLevel"
                                        class="mt-1 font-semibold
                                        text-gray-800 capitalize">
                                        N/A
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ADD-ON INFORMATION --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Add-on Information
                        </h3>

                        <div class="bg-gray-50 rounded-xl p-4">

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Add-on
                                    </p>

                                    <p id="modalAddonName" class="mt-1 font-semibold text-gray-800">
                                        None
                                    </p>

                                </div>


                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Duration
                                    </p>

                                    <p id="modalAddonDuration" class="mt-1 font-semibold text-gray-800">
                                        N/A
                                    </p>

                                </div>


                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Price
                                    </p>

                                    <p id="modalAddonPrice" class="mt-1 font-semibold text-gray-800">
                                        ₱0.00
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================== --}}
                    {{-- PAYMENT INFORMATION --}}
                    {{-- ====================================================== --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Payment Information
                        </h3>

                        <div class="bg-gray-50 rounded-xl p-4">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                {{-- Payment Method --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Payment Method
                                    </p>

                                    <p id="modalPaymentMethod" class="mt-1 font-semibold text-gray-800">
                                        N/A
                                    </p>

                                </div>


                                {{-- Payment Type --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Payment Type
                                    </p>

                                    <p id="modalPaymentType" class="mt-1 font-semibold text-gray-800">
                                        N/A
                                    </p>

                                </div>


                                {{-- Payment Amount --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Payment Amount
                                    </p>

                                    <p id="modalPaymentAmount" class="mt-1 font-semibold text-gray-800">
                                        ₱0.00
                                    </p>

                                </div>


                                {{-- Amount Paid --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Amount Paid
                                    </p>

                                    <p id="modalAmountPaid" class="mt-1 font-semibold text-gray-800">
                                        ₱0.00
                                    </p>

                                </div>


                                {{-- Payment Status --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Payment Status
                                    </p>

                                    <div id="modalPaymentStatus" class="mt-1">
                                        N/A
                                    </div>

                                </div>


                                {{-- Paid Date --}}

                                <div>

                                    <p
                                        class="text-xs text-gray-400
                                        uppercase font-semibold">
                                        Paid Date
                                    </p>

                                    <p id="modalPaymentDate" class="mt-1 font-semibold text-gray-800">
                                        N/A
                                    </p>

                                </div>

                            </div>


                            {{-- Payment Reference --}}

                            <div class="mt-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Payment Reference
                                </p>

                                <p id="modalPaymentReference"
                                    class="mt-1 text-sm font-medium
                                    text-gray-800 break-all">
                                    N/A
                                </p>

                            </div>


                            {{-- PayMongo Payment ID --}}

                            <div class="mt-4">

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    PayMongo Payment ID
                                </p>

                                <p id="modalPaymentId"
                                    class="mt-1 text-sm font-medium
                                    text-gray-600 break-all">
                                    N/A
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- CONDITION INFORMATION --}}

                    <div>

                        <h3
                            class="text-sm font-bold text-gray-800
                            uppercase tracking-wide mb-3">
                            Customer Condition
                        </h3>

                        <div class="bg-gray-50 rounded-xl p-4 space-y-4">

                            <div>

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Previous Operations
                                </p>

                                <p id="modalPreviousOperations" class="mt-1 text-gray-800 capitalize">
                                    N/A
                                </p>

                            </div>


                            <div>

                                <p
                                    class="text-xs text-gray-400
                                    uppercase font-semibold">
                                    Body Problem
                                </p>

                                <p id="modalBodyProblem"
                                    class="mt-1 text-gray-700
                                    whitespace-pre-line">
                                    N/A
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- MODAL FOOTER --}}

                <div
                    class="sticky bottom-0 bg-white border-t
                    border-gray-100 px-6 py-4 flex justify-end">

                    <button type="button" onclick="closeAppointmentModal()"
                        class="px-6 py-2.5 bg-gray-200
                        hover:bg-gray-300 text-gray-700
                        font-semibold rounded-lg transition">
                        Close
                    </button>

                </div>

            </div>

        </div>

    </div>

    {{-- ================================================================ --}}
    {{-- THERAPIST CHANGE REQUEST MODAL --}}
    {{-- ================================================================ --}}

    <div id="therapistChangeModal" class="hidden fixed inset-0 z-110 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeTherapistChangeModal()"></div>

        <div class="relative min-h-screen flex items-center justify-center p-4">

            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl" onclick="event.stopPropagation()">

                <div class="border-b border-gray-100 px-6 py-5">
                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#849753]">
                                Customer Notification
                            </p>

                            <h2 class="mt-1 text-xl font-bold text-gray-800">
                                Request Therapist Change
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Appointment #<span id="therapistChangeAppointmentId">--</span>
                            </p>
                        </div>

                        <button type="button" onclick="closeTherapistChangeModal()"
                            class="text-2xl font-bold leading-none text-gray-400 hover:text-gray-700">
                            &times;
                        </button>

                    </div>
                </div>

                <form id="therapistChangeForm" method="POST" onsubmit="submitTherapistChangeRequest(event)"
                    class="p-6">
                    @csrf

                    <div class="mb-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                            Currently Assigned Therapist
                        </p>

                        <p id="therapistChangeCurrentTherapist" class="mt-1 font-semibold text-gray-800">
                            N/A
                        </p>
                    </div>

                    <div>
                        <label for="therapistChangeReason" class="mb-2 block text-sm font-semibold text-gray-700">
                            Reason for Therapist Change
                        </label>

                        <textarea id="therapistChangeReason" name="reason" rows="4" minlength="5" maxlength="1000" required
                            placeholder="Explain why this appointment requires a therapist change..."
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20"></textarea>

                        <p class="mt-1 text-xs text-gray-400">
                            The customer will receive this explanation and can choose an eligible replacement therapist.
                        </p>
                    </div>

                    <div class="mt-6 flex gap-3">

                        <button type="button" onclick="closeTherapistChangeModal()"
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                            Cancel
                        </button>

                        <button id="submitTherapistChangeButton" type="submit"
                            class="flex-1 rounded-lg bg-[#849753] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6F4E37]">
                            Send Request
                        </button>

                    </div>

                    <div id="therapistChangeLoading" class="hidden mt-5 text-center">
                        <div class="mx-auto h-8 w-8 animate-spin rounded-full border-4 border-gray-200 border-t-[#849753]">
                        </div>

                        <p class="mt-2 text-sm text-gray-500">
                            Sending therapist change request...
                        </p>
                    </div>

                </form>

            </div>

        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- THERAPIST CHANGE DETAILS MODAL --}}
    {{-- ================================================================ --}}

    <div id="therapistChangeDetailsModal" class="hidden fixed inset-0 z-120 overflow-y-auto" role="dialog"
        aria-modal="true">

        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeTherapistChangeDetails()">
        </div>

        <div class="relative min-h-screen flex items-center justify-center p-4">

            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl" onclick="event.stopPropagation()">

                {{-- HEADER --}}
                <div class="border-b border-gray-100 px-6 py-5">

                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-green-600">
                                Customer Confirmation
                            </p>

                            <h2 class="mt-1 text-xl font-bold text-gray-800">
                                Therapist Reassigned
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Appointment #<span id="changedAppointmentId">--</span>
                            </p>
                        </div>

                        <button type="button" onclick="closeTherapistChangeDetails()"
                            class="text-2xl font-bold leading-none text-gray-400 hover:text-gray-700">
                            &times;
                        </button>

                    </div>

                </div>

                {{-- CONTENT --}}
                <div class="space-y-5 p-6">

                    <div class="rounded-xl border border-green-200 bg-green-50 p-4">

                        <div class="flex items-center gap-2">

                            <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />

                            </svg>

                            <p class="font-semibold text-green-800">
                                Customer successfully selected a new therapist.
                            </p>

                        </div>

                    </div>

                    {{-- NEW THERAPIST --}}
                    <div class="rounded-xl bg-gray-50 p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                            Currently Assigned Therapist
                        </p>

                        <p id="changedTherapistName" class="mt-2 text-lg font-bold text-gray-800">
                            N/A
                        </p>

                    </div>

                    {{-- REASON --}}
                    <div>

                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                            Original Reason for Therapist Change
                        </p>

                        <div class="rounded-xl border border-gray-200 bg-white p-4">

                            <p id="changedTherapistReason"
                                class="whitespace-pre-line text-sm leading-relaxed text-gray-700">
                                N/A
                            </p>

                        </div>

                    </div>

                    {{-- TIMESTAMPS --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Request Sent
                            </p>

                            <p id="changedRequestedAt" class="mt-2 text-sm font-semibold text-gray-800">
                                N/A
                            </p>

                        </div>

                        <div class="rounded-xl bg-gray-50 p-4">

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Customer Responded
                            </p>

                            <p id="changedRespondedAt" class="mt-2 text-sm font-semibold text-gray-800">
                                N/A
                            </p>

                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="flex justify-end border-t border-gray-100 px-6 py-4">

                    <button type="button" onclick="closeTherapistChangeDetails()"
                        class="rounded-lg bg-[#849753] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6F4E37]">
                        Close
                    </button>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')
    <script>
        // ============================================================
        // THERAPIST CHANGE DETAILS MODAL
        // ============================================================

        const therapistChangeDetailsModal =
            document.getElementById('therapistChangeDetailsModal');

        function openTherapistChangeDetails(button) {

            document.getElementById('changedAppointmentId').textContent =
                button.dataset.appointmentId;

            document.getElementById('changedTherapistName').textContent =
                button.dataset.therapist;

            document.getElementById('changedTherapistReason').textContent =
                button.dataset.reason || 'No reason provided.';

            document.getElementById('changedRequestedAt').textContent =
                button.dataset.requested || 'N/A';

            document.getElementById('changedRespondedAt').textContent =
                button.dataset.responded || 'N/A';

            therapistChangeDetailsModal.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');
        }

        function closeTherapistChangeDetails() {

            therapistChangeDetailsModal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }
        // ============================================================
        // GET MODAL
        // ============================================================

        const appointmentModal =
            document.getElementById('appointmentModal');


        // ============================================================
        // OPEN APPOINTMENT MODAL
        // ============================================================

        function openAppointmentModal(row) {

            // --------------------------------------------------------
            // Get appointment data from data-* attributes
            // --------------------------------------------------------

            const id =
                row.dataset.id;

            const userName =
                row.dataset.userName;

            const userEmail =
                row.dataset.userEmail;

            const serviceName =
                row.dataset.serviceName;

            const serviceDescription =
                row.dataset.serviceDescription;

            const serviceDuration =
                row.dataset.serviceDuration;

            const servicePrice =
                row.dataset.servicePrice;

            const level =
                row.dataset.level;

            const addonName =
                row.dataset.addonName;

            const addonDuration =
                row.dataset.addonDuration;

            const addonPrice =
                row.dataset.addonPrice;

            const previousOperations =
                row.dataset.previousOperations;

            const bodyProblem =
                row.dataset.bodyProblem;

            const therapist =
                row.dataset.therapist;

            const date =
                row.dataset.date;

            const timeStart =
                row.dataset.timeStart;

            const timeEnd =
                row.dataset.timeEnd;

            const status =
                row.dataset.status;


            // --------------------------------------------------------
            // Payment data
            // --------------------------------------------------------

            const paymentMethod =
                row.dataset.paymentMethod;

            const paymentType =
                row.dataset.paymentType;

            const paymentAmount =
                row.dataset.paymentAmount;

            const amountPaid =
                row.dataset.amountPaid;

            const paymentStatus =
                row.dataset.paymentStatus;

            const paymentReference =
                row.dataset.paymentReference;

            const paymentId =
                row.dataset.paymentId;

            const paymentDate =
                row.dataset.paymentDate;


            // --------------------------------------------------------
            // Format status for display
            // --------------------------------------------------------

            let formattedStatus = status;

            switch (status) {

                case 'completed':
                    formattedStatus = 'Completed';
                    break;

                case 'confirm':
                    formattedStatus = 'Confirmed';
                    break;

                case 'pending':
                    formattedStatus = 'Pending';
                    break;

                case 'rejected':
                    formattedStatus = 'Rejected';
                    break;

                case 'cancelled':
                    formattedStatus = 'Cancelled';
                    break;

                case 'no show':
                    formattedStatus = 'No Show';
                    break;

                case 'failed':
                    formattedStatus = 'Failed';
                    break;

                default:
                    formattedStatus = status || 'N/A';
                    break;

            }


            // ========================================================
            // MODAL TITLE
            // ========================================================

            document.getElementById(
                    'appointmentModalTitle'
                ).textContent =
                'Appointment #' + id;


            // ========================================================
            // CUSTOMER
            // ========================================================

            document.getElementById(
                    'modalUserName'
                ).textContent =
                userName;

            document.getElementById(
                    'modalUserEmail'
                ).textContent =
                userEmail;


            // User initial

            const initial =
                userName !== 'N/A' ?
                userName.charAt(0).toUpperCase() :
                'N';

            // ========================================================
            // APPOINTMENT
            // ========================================================

            document.getElementById(
                    'modalDate'
                ).textContent =
                date;

            document.getElementById(
                    'modalTime'
                ).textContent =
                timeStart + ' - ' + timeEnd;

            document.getElementById(
                    'modalTherapist'
                ).textContent =
                therapist;

            document.getElementById(
                    'modalStatus'
                ).textContent =
                formattedStatus;


            // ========================================================
            // SERVICE
            // ========================================================

            document.getElementById(
                    'modalServiceName'
                ).textContent =
                serviceName;

            document.getElementById(
                    'modalServiceDescription'
                ).textContent =
                serviceDescription;

            document.getElementById(
                    'modalServiceDuration'
                ).textContent =
                serviceDuration + ' minutes';

            document.getElementById(
                    'modalServicePrice'
                ).textContent =
                '₱' + servicePrice;

            document.getElementById(
                    'modalLevel'
                ).textContent =
                level;


            // ========================================================
            // ADD-ON
            // ========================================================

            document.getElementById(
                    'modalAddonName'
                ).textContent =
                addonName;

            document.getElementById(
                    'modalAddonDuration'
                ).textContent =
                addonDuration;

            document.getElementById(
                    'modalAddonPrice'
                ).textContent =
                '₱' + addonPrice;


            // ========================================================
            // PAYMENT
            // ========================================================

            let formattedPaymentMethod =
                paymentMethod;

            if (paymentMethod === 'gcash') {

                formattedPaymentMethod =
                    'GCash';

            } else if (paymentMethod === 'branch') {

                formattedPaymentMethod =
                    'Pay at Counter';

            } else if (paymentMethod) {

                formattedPaymentMethod =
                    paymentMethod.charAt(0).toUpperCase() +
                    paymentMethod.slice(1);

            }


            let formattedPaymentType =
                paymentType;

            if (paymentType === 'full') {

                formattedPaymentType =
                    'Full Payment';

            } else if (paymentType === 'downpayment') {

                formattedPaymentType =
                    'Downpayment';

            } else if (paymentType) {

                formattedPaymentType =
                    paymentType.charAt(0).toUpperCase() +
                    paymentType.slice(1);

            }


            let paymentStatusHtml = '';


            switch (paymentStatus) {

                case 'paid':

                    paymentStatusHtml = `
                    <span>

                       

                        Paid

                    </span>
                `;

                    break;


                case 'pending':

                    paymentStatusHtml = `
                     <span>

                       

                        Pending

                    </span>
                `;

                    break;


                case 'failed':

                    paymentStatusHtml = `
                     <span>

                       

                        Failed

                    </span>
                `;

                    break;

                case 'unpaid':

                    paymentStatusHtml = `
                     <span>

                       

                        Unpaid

                    </span>
                `;

                    break;


                default:

                    paymentStatusHtml = `
                    <span>
                    

                        ${paymentStatus || 'Unpaid'}

                    </span>
                `;

                    break;

            }


            document.getElementById(
                    'modalPaymentMethod'
                ).textContent =
                formattedPaymentMethod || 'N/A';


            document.getElementById(
                    'modalPaymentType'
                ).textContent =
                formattedPaymentType || 'N/A';


            document.getElementById(
                    'modalPaymentAmount'
                ).textContent =
                '₱' + (paymentAmount || '0.00');


            document.getElementById(
                    'modalAmountPaid'
                ).textContent =
                '₱' + (amountPaid || '0.00');


            document.getElementById(
                    'modalPaymentStatus'
                ).innerHTML =
                paymentStatusHtml;


            document.getElementById(
                    'modalPaymentReference'
                ).textContent =
                paymentReference || 'N/A';


            document.getElementById(
                    'modalPaymentId'
                ).textContent =
                paymentId || 'N/A';


            document.getElementById(
                    'modalPaymentDate'
                ).textContent =
                paymentDate || 'N/A';


            // ========================================================
            // CONDITION
            // ========================================================

            document.getElementById(
                    'modalPreviousOperations'
                ).textContent =
                previousOperations;

            document.getElementById(
                    'modalBodyProblem'
                ).textContent =
                bodyProblem;


            // ========================================================
            // SHOW MODAL
            // ========================================================

            appointmentModal.classList.remove('hidden');


            // Prevent background page scrolling

            document.body.classList.add(
                'overflow-hidden'
            );

        }


        // ============================================================
        // CLOSE MODAL
        // ============================================================

        function closeAppointmentModal() {

            appointmentModal.classList.add(
                'hidden'
            );


            // Allow page scrolling again

            document.body.classList.remove(
                'overflow-hidden'
            );

        }


        // ============================================================
        // ESCAPE KEY CLOSE
        // ============================================================

        document.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Escape') {

                    closeAppointmentModal();

                }

            }
        );



        // ============================================================
        // THERAPIST CHANGE REQUEST MODAL
        // ============================================================

        const therapistChangeModal = document.getElementById('therapistChangeModal');

        function openTherapistChangeModal(button) {

            const appointmentId = button.dataset.appointmentId;
            const therapist = button.dataset.therapist;
            const action = button.dataset.action;

            document.getElementById('therapistChangeAppointmentId').textContent = appointmentId;

            document.getElementById('therapistChangeCurrentTherapist').textContent = therapist;

            document.getElementById('therapistChangeForm').action = action;

            document.getElementById('therapistChangeReason').value = '';

            document.getElementById('therapistChangeForm').querySelectorAll('button').forEach(button => {
                button.disabled = false;
            });

            document.getElementById('therapistChangeLoading').classList.add('hidden');

            therapistChangeModal.classList.remove('hidden');

            document.body.classList.add('overflow-hidden');
        }

        function closeTherapistChangeModal() {

            therapistChangeModal.classList.add('hidden');

            document.body.classList.remove('overflow-hidden');
        }

        function submitTherapistChangeRequest(event) {

            const form = event.target;

            if (!form.reportValidity()) {
                event.preventDefault();
                return;
            }

            document.getElementById('therapistChangeLoading').classList.remove('hidden');

            const submitButton = document.getElementById('submitTherapistChangeButton');

            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';

            form.querySelectorAll('button[type="button"]').forEach(button => {
                button.disabled = true;
            });

            // Allow the browser to submit the form normally.
        }

        // Close request modal with Escape
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape' && !therapistChangeModal.classList.contains('hidden')) {
                closeTherapistChangeModal();
            }

        });

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                !therapistChangeDetailsModal.classList.contains('hidden')
            ) {
                closeTherapistChangeDetails();
            }

        });
    </script>
@endpush
