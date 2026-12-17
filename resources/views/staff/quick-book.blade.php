@extends('layouts.staff')

@section('content')
    <div x-data="quickBook()" x-init="init()" class="min-h-screen bg-[#D6BB9E] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            {{-- =========================================================
            HEADER
        ========================================================== --}}
            <div class="mb-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <h1 class="text-2xl font-bold text-[#2F2420] sm:text-3xl">
                            Quick Book
                        </h1>

                    </div>

                </div>
            </div>



            {{-- =========================================================
            FORM
        ========================================================== --}}
            <form method="POST" action="{{ route('staff.quick-book.store') }}" @submit="submitting = true">
                @csrf

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                    {{-- =================================================
                    LEFT / MAIN FORM
                ================================================== --}}
                    <div class="space-y-6 xl:col-span-2">

                        {{-- =================================================
                        CUSTOMER INFORMATION
                    ================================================== --}}
                        <div class="rounded-2xl bg-white p-6 shadow-sm border-4 border-[#849753]">

                            <div class="mb-6 flex items-start gap-4">
                                <div>
                                    <h2 class="text-lg font-bold text-[#2F2420]">
                                        Customer Information
                                    </h2>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Customer Name --}}
                                <div class="md:col-span-2">

                                    <label for="customer_name" class="mb-2 block text-sm font-semibold text-gray-700 ">
                                        Customer Name
                                    </label>

                                    <input type="text" id="customer_name" name="customer_name"
                                        value="{{ old('customer_name') }}" required maxlength="255"
                                        placeholder="Enter customer name"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">

                                    @error('customer_name')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Phone --}}
                                <div>

                                    <label for="phone" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Phone Number
                                    </label>

                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                                        maxlength="20" placeholder="09XXXXXXXXX"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">

                                    @error('phone')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Email --}}
                                <div>

                                    <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Email
                                        <span class="text-xs font-normal text-gray-400">
                                            (optional)
                                        </span>
                                    </label>

                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        maxlength="255" placeholder="customer@example.com"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">

                                    @error('email')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>
                        </div>

                        {{-- =================================================
                        APPOINTMENT DETAILS
                    ================================================== --}}
                        <div class="rounded-2xl bg-white p-6 shadow-sm border-4 border-[#849753]">

                            <div class="mb-6 flex items-start gap-4">
                                <div>
                                    <h2 class="text-lg font-bold text-[#2F2420]">
                                        Appointment Details
                                    </h2>
                                </div>

                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Service --}}
                                <div>

                                    <label for="service_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Service
                                    </label>

                                    <select id="service_id" name="service_id" x-model="serviceId" @change="serviceChanged()"
                                        required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">
                                        <option value="">
                                            Select a service
                                        </option>

                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}" data-price="{{ $service->price }}"
                                                data-duration="{{ $service->duration_minutes }}">
                                                {{ $service->name }}
                                                {{ $service->description }}

                                                @if (!empty($service->type))
                                                    — {{ $service->type }}
                                                @endif

                                                ({{ $service->duration_minutes }} min —
                                                ₱{{ number_format((float) $service->price, 2) }})
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('service_id')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Level --}}
                                <div>

                                    <label for="level" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Massage Level
                                    </label>

                                    <select id="level" name="level" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">
                                        <option value="">
                                            Select level
                                        </option>

                                        <option value="gentle" {{ old('level') === 'gentle' ? 'selected' : '' }}>
                                            Gentle
                                        </option>

                                        <option value="mild" {{ old('level') === 'mild' ? 'selected' : '' }}>
                                            Mild
                                        </option>

                                        <option value="hard" {{ old('level') === 'hard' ? 'selected' : '' }}>
                                            Hard
                                        </option>
                                    </select>

                                    @error('level')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Add-on --}}
                                <div>

                                    <label for="add_on_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Add-on
                                    </label>

                                    <select id="add_on_id" name="add_on_id" x-model="addOnId" @change="addOnChanged()"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">
                                        <option value="">
                                            No add-on
                                        </option>

                                        @foreach ($addOns as $addOn)
                                            <option value="{{ $addOn->id }}" data-price="{{ $addOn->price }}"
                                                data-duration="{{ $addOn->duration_minutes }}">
                                                {{ $addOn->name }}

                                                @if ($addOn->duration_minutes !== null)
                                                    ({{ $addOn->duration_minutes }} min —
                                                @endif

                                                ₱{{ number_format((float) $addOn->price, 2) }}

                                                @if ($addOn->duration_minutes !== null)
                                                    )
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('add_on_id')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Previous Operations --}}
                                <div>

                                    <label for="has_previous_operations"
                                        class="mb-2 block text-sm font-semibold text-gray-700">
                                        Previous Operations?
                                    </label>

                                    <select id="has_previous_operations" name="has_previous_operations" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">
                                        <option value="">
                                            Select an option
                                        </option>

                                        <option value="yes"
                                            {{ old('has_previous_operations') === 'yes' ? 'selected' : '' }}>
                                            Yes
                                        </option>

                                        <option value="no"
                                            {{ old('has_previous_operations') === 'no' ? 'selected' : '' }}>
                                            No
                                        </option>
                                    </select>

                                    @error('has_previous_operations')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>


                                {{-- Therapist --}}
                                <div class="md:col-span-2">

                                    <label for="therapist_id" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Therapist
                                    </label>

                                    <select id="therapist_id" name="therapist_id" x-model="therapistId"
                                        @change="therapistChanged()" :disabled="loadingTherapists || !appointmentDate"
                                        required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20 disabled:cursor-not-allowed disabled:bg-gray-100">
                                        <option value="">Select a therapist</option>

                                        @foreach ($therapists as $therapist)
                                            <option value="{{ $therapist->id }}">
                                                {{ $therapist->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <p x-show="loadingTherapists" x-cloak class="mt-2 text-xs text-gray-500">
                                        Checking assigned and available therapists...
                                    </p>

                                    <p x-show="!loadingTherapists && therapistsLoaded && availableTherapists.length === 0"
                                        x-cloak class="mt-2 text-xs text-amber-600">
                                        No therapists are assigned and available for this date.
                                    </p>

                                    @error('therapist_id')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>


                                {{-- Body Problem --}}
                                <div class="md:col-span-2">

                                    <label for="body_problem" class="mb-2 block text-sm font-semibold text-gray-700">
                                        Body Problem / Notes
                                        <span class="text-xs font-normal text-gray-400">
                                            (optional)
                                        </span>
                                    </label>

                                    <textarea id="body_problem" name="body_problem" rows="4" maxlength="2000"
                                        placeholder="Enter any body problem, pain area, or important notes..."
                                        class="w-full resize-none rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">{{ old('body_problem') }}</textarea>

                                    @error('body_problem')
                                        <p class="mt-1 text-xs text-red-500">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>
                        </div>

                        {{-- =================================================
                        SCHEDULE
                    ================================================== --}}
                        <div class="rounded-2xl bg-white p-6 shadow-sm border-4 border-[#849753]">

                            <div class="mb-6 flex items-start gap-4">
                                <div>
                                    <h2 class="text-lg font-bold text-[#2F2420]">
                                        Schedule
                                    </h2>
                                </div>

                            </div>

                            {{-- Date --}}
                            <div class="mb-6">

                                <label for="appointment_date" class="mb-2 block text-sm font-semibold text-gray-700">
                                    Appointment Date
                                </label>

                                <input type="date" id="appointment_date" name="appointment_date"
                                    x-model="appointmentDate" @change="dateChanged()"
                                    min="{{ now()->timezone('Asia/Manila')->format('Y-m-d') }}" required
                                    class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/20">




                                @error('appointment_date')
                                    <p class="mt-1 text-xs text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- Duration information --}}
                            <div x-show="totalDuration > 0" x-cloak
                                class="mb-6 rounded-xl border border-[#849753]/20 bg-[#849753]/5 px-4 py-4">
                                <div class="flex items-center justify-between gap-4">

                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-[#849753]">
                                            Appointment Duration
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-[#2F2420]">
                                            <span x-text="totalDuration"></span> minutes
                                        </p>
                                    </div>

                                    <div class="text-right">

                                        <p class="text-xs text-gray-400">
                                            Total
                                        </p>

                                        <p class="text-base font-bold text-[#849753]">
                                            ₱<span x-text="totalAmount.toFixed(2)"></span>
                                        </p>

                                    </div>

                                </div>
                            </div>

                            {{-- Loading --}}
                            <div x-show="loadingSlots" x-cloak
                                class="rounded-xl border border-[#849753]/20 bg-[#849753]/5 px-4 py-4">
                                <div class="flex items-center gap-3">

                                    <div
                                        class="h-5 w-5 animate-spin rounded-full border-2 border-[#849753]/30 border-t-[#849753]">
                                    </div>

                                    <p class="text-sm text-gray-600">
                                        Checking therapist availability...
                                    </p>

                                </div>
                            </div>

                            {{-- Error --}}
                            <div x-show="slotError" x-cloak
                                class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                                <p class="text-sm text-red-600" x-text="slotError"></p>
                            </div>

                            {{-- No slots --}}
                            <div x-show="!loadingSlots && slotsLoaded && availableSlots.length === 0" x-cloak
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-6 text-center">

                                <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>

                                <p class="mt-3 text-sm font-semibold text-gray-700">
                                    No available times
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    This therapist has no available appointment times
                                    for the selected date.
                                </p>

                            </div>

                            {{-- Slots --}}
                            <div x-show="!loadingSlots && slotsLoaded" x-cloak>

                                {{-- Early morning --}}
                                <div class="mb-7">



                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">


                                        <template x-for="slot in earlySlots" :key="slot.start">
                                            <button type="button" @click="selectSlot(slot)"
                                                :disabled="slot.status !== 'available'"
                                                :class="{
                                                    'border-[#849753] bg-[#849753] text-white shadow-sm': selectedTime ===
                                                        slot.time && slot.status === 'available',
                                                
                                                    'border-gray-200 bg-white text-gray-700 hover:border-[#849753] hover:bg-[#849753]/5': selectedTime !==
                                                        slot.time && slot.status === 'available',
                                                
                                                    'cursor-not-allowed border-red-200 bg-red-50 text-red-400': slot
                                                        .status === 'booked',
                                                
                                                }"
                                                class="rounded-xl border px-3 py-3 text-center text-sm font-semibold transition">
                                                <span class="block" x-text="slot.label"></span>

                                                <span x-show="slot.status === 'booked'"
                                                    class="mt-1 block text-[10px] font-medium">
                                                    Booked
                                                </span>
                                            </button>
                                        </template>

                                    </div>
                                </div>

                                {{-- Main schedule --}}
                                <div>

                                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">


                                        <template x-for="slot in mainSlots" :key="slot.start">
                                            <button type="button" @click="selectSlot(slot)"
                                                :disabled="slot.status !== 'available'"
                                                :class="{
                                                    'border-[#849753] bg-[#849753] text-white shadow-sm': selectedTime ===
                                                        slot.time && slot.status === 'available',
                                                
                                                    'border-gray-200 bg-white text-gray-700 hover:border-[#849753] hover:bg-[#849753]/5': selectedTime !==
                                                        slot.time && slot.status === 'available',
                                                
                                                    'cursor-not-allowed border-red-200 bg-red-50 text-red-400': slot
                                                        .status === 'booked',
                                                
                                                }"
                                                class="rounded-xl border px-3 py-3 text-center text-sm font-semibold transition">
                                                <span class="block" x-text="slot.label"></span>

                                                <span x-show="slot.status === 'booked'"
                                                    class="mt-1 block text-[10px] font-medium">
                                                    Booked
                                                </span>
                                            </button>
                                        </template>

                                    </div>
                                </div>
                            </div>

                            {{-- Hidden time --}}
                            <input type="hidden" name="appointment_time" x-model="selectedTime">

                            {{-- Selected appointment --}}
                            <div x-show="selectedTime" x-cloak
                                class="mt-6 rounded-xl border border-[#849753]/30 bg-[#849753]/10 px-4 py-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#849753]">
                                    Selected Appointment
                                </p>

                                <p class="mt-1 text-sm font-bold text-[#2F2420]" x-text="selectedLabel"></p>
                            </div>

                        </div>


                        {{-- =================================================
    PAYMENT
================================================== --}}
                        <div class="rounded-2xl bg-white p-6 shadow-sm border-4 border-[#849753]">

                            <div class="mb-6">
                                <h2 class="text-lg font-bold text-[#2F2420]">
                                    Payment
                                </h2>
                            </div>

                            {{-- PAYMENT METHOD --}}
                            <div class="space-y-3">

                                {{-- GCASH --}}
                                <label
                                    class="flex cursor-pointer items-center justify-between rounded-xl border-2 border-[#849753] bg-[#849753]/5 px-4 py-4 transition hover:bg-[#849753]/10">

                                    <div class="flex items-center gap-3 ">

                                        <input type="radio" name="payment_method" value="gcash"
                                            class="h-4 w-4 accent-[#849753]" required>

                                        <div>
                                            <p class="text-sm font-bold text-[#2F2420]">
                                                GCash
                                            </p>
                                        </div>

                                    </div>
                                </label>

                                {{-- PAY AT COUNTER --}}
                                <label
                                    class="flex cursor-pointer items-center justify-between rounded-xl border-2 border-[#849753] bg-[#849753]/5 px-4 py-4 transition hover:bg-[#849753]/10">

                                    <div class="flex items-center gap-3">

                                        <input type="radio" name="payment_method" value="branch"
                                            class="h-4 w-4 accent-[#849753]" required>

                                        <div>
                                            <p class="text-sm font-bold text-[#2F2420]">
                                                Pay at Counter
                                            </p>
                                        </div>
                                    </div>
                                </label>

                            </div>

                            {{-- =================================================
        PAYMENT STATUS
        PAID ONLY
    ================================================== --}}
                            <div class="mt-5">

                                <label class="mb-3 block text-sm font-semibold text-gray-700">
                                    Payment Status
                                </label>

                                <div class="rounded-xl border-2 border-[#849753] bg-[#849753]/10 px-4 py-4">

                                    <p class="text-sm font-bold text-[#2F2420]">
                                        Paid
                                    </p>

                                </div>

                                {{-- Always submit paid --}}
                                <input type="hidden" name="payment_status" value="paid">

                            </div>

                        </div>


                    </div>

                    {{-- =================================================
                    RIGHT / SUMMARY
                ================================================== --}}
                    <div class="xl:col-span-1">

                        <div class="sticky top-6 rounded-2xl bg-white p-6 shadow-sm border-4 border-[#849753]">

                            <div class="flex items-center justify-between">

                                <h2 class="text-lg font-bold text-[#2F2420]">
                                    Appointment Summary
                                </h2>

                            </div>

                            <div class="mt-6 space-y-4">

                                {{-- Customer --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Customer
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="customerName || 'Not provided'"></p>

                                </div>

                                {{-- Service --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Service
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="serviceName || 'Not selected'"></p>

                                </div>

                                {{-- Add-on --}}
                                <div x-show="addOnId">

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Add-on
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800" x-text="addOnName"></p>

                                </div>

                                {{-- Therapist --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Therapist
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="therapistName || 'Not selected'"></p>

                                </div>

                                {{-- Date --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Date
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="formattedDate || 'Not selected'"></p>

                                </div>

                                {{-- Time --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Time
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="selectedLabel || 'Not selected'"></p>

                                </div>

                                {{-- Duration --}}
                                <div>

                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Duration
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-gray-800"
                                        x-text="totalDuration + ' minutes'"></p>

                                </div>

                            </div>

                            <div class="my-6 border-t border-gray-100"></div>

                            {{-- Pricing --}}
                            <div class="space-y-3">

                                <div class="flex items-center justify-between text-sm">

                                    <span class="text-gray-500">
                                        Service
                                    </span>

                                    <span class="font-medium text-gray-800">
                                        ₱<span x-text="servicePrice.toFixed(2)"></span>
                                    </span>

                                </div>

                                <div x-show="addOnPrice > 0" class="flex items-center justify-between text-sm">

                                    <span class="text-gray-500">
                                        Add-on
                                    </span>

                                    <span class="font-medium text-gray-800">
                                        ₱<span x-text="addOnPrice.toFixed(2)"></span>
                                    </span>

                                </div>

                                <div class="flex items-center justify-between border-t border-gray-100 pt-3">

                                    <span class="text-base font-bold text-[#2F2420]">
                                        Total
                                    </span>

                                    <span class="text-xl font-bold text-[#849753]">
                                        ₱<span x-text="totalAmount.toFixed(2)"></span>
                                    </span>

                                </div>

                            </div>

                            {{-- Payment summary --}}
                            <div class="mt-5 rounded-xl bg-gray-50 px-4 py-3">

                                <div class="flex items-center justify-between">

                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Payment
                                    </span>

                                    <span class="text-xs font-bold uppercase text-green-600"
                                        x-text="paymentStatus"></span>

                                </div>

                            </div>

                            {{-- Submit --}}
                            <button type="submit"
                                :disabled="submitting ||
                                    !serviceId ||
                                    !therapistId ||
                                    !appointmentDate ||
                                    !selectedTime"
                                class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#748645] disabled:cursor-not-allowed disabled:opacity-50">

                                <template x-if="!submitting">

                                    <span class="flex items-center gap-2">


                                        Create Walk-in Appointment

                                    </span>

                                </template>

                                <template x-if="submitting">

                                    <span class="flex items-center gap-2">

                                        <span
                                            class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>

                                        Creating Appointment...

                                    </span>

                                </template>

                            </button>


                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- ============================================================
     ALPINE COMPONENT
============================================================= --}}
    <script>
        function quickBook() {
            return {
                serviceId: @js(old('service_id', '')),
                addOnId: @js(old('add_on_id', '')),
                therapistId: @js(old('therapist_id', '')),

                appointmentDate: @js(old('appointment_date', now()->timezone('Asia/Manila')->format('Y-m-d'))),

                selectedTime: @js(old('appointment_time', '')),

                paymentStatus: @js(old('payment_status', 'paid')),

                customerName: @js(old('customer_name', '')),

                slots: [],
                loadingSlots: false,
                slotsLoaded: false,
                slotError: '',

                loadingTherapists: false,
                therapistsLoaded: false,
                availableTherapists: [],

                submitting: false,

                servicePrice: 0,
                serviceDuration: 0,
                serviceName: '',

                addOnPrice: 0,
                addOnDuration: 0,
                addOnName: '',

                therapistName: '',

                totalAmount: 0,
                totalDuration: 0,

                // Prevent an older response from overwriting newer results.
                therapistRequestNumber: 0,
                slotRequestNumber: 0,

                async init() {
                    this.updateCustomerName();

                    const customerInput = document.getElementById('customer_name');

                    if (customerInput) {
                        customerInput.addEventListener('input', () => {
                            this.customerName = customerInput.value;
                        });
                    }

                    this.updateService();
                    this.updateAddOn();
                    this.updateTotals();

                    await this.loadTherapists();

                    this.updateTherapist();

                    if (
                        this.serviceId &&
                        this.therapistId &&
                        this.appointmentDate
                    ) {
                        await this.loadSlots();
                    }
                },

                updateCustomerName() {
                    const input = document.getElementById('customer_name');

                    this.customerName = input?.value || '';
                },

                updateService() {
                    const select = document.getElementById('service_id');

                    if (!select) {
                        return;
                    }

                    const option = select.options[select.selectedIndex];

                    if (!option || !option.value) {
                        this.serviceId = '';
                        this.servicePrice = 0;
                        this.serviceDuration = 0;
                        this.serviceName = '';

                        this.updateTotals();

                        return;
                    }

                    this.serviceId = option.value;

                    this.servicePrice = parseFloat(option.dataset.price || 0);

                    this.serviceDuration = parseInt(
                        option.dataset.duration || 0,
                        10
                    );

                    this.serviceName = option.textContent.trim();

                    this.updateTotals();
                },

                updateAddOn() {
                    const select = document.getElementById('add_on_id');

                    if (!select) {
                        return;
                    }

                    const option = select.options[select.selectedIndex];

                    if (!option || !option.value) {
                        this.addOnId = '';
                        this.addOnPrice = 0;
                        this.addOnDuration = 0;
                        this.addOnName = '';

                        this.updateTotals();

                        return;
                    }

                    this.addOnId = option.value;

                    this.addOnPrice = parseFloat(option.dataset.price || 0);

                    this.addOnDuration = parseInt(
                        option.dataset.duration || 0,
                        10
                    );

                    this.addOnName = option.textContent.trim();

                    this.updateTotals();
                },

                updateTherapist() {
                    const select = document.getElementById('therapist_id');

                    if (!select) {
                        this.therapistName = '';
                        return;
                    }

                    const option = select.options[select.selectedIndex];

                    if (!option || !option.value) {
                        this.therapistName = '';
                        return;
                    }

                    this.therapistId = option.value;
                    this.therapistName = option.textContent.trim();
                },

                updateTotals() {
                    this.totalAmount = this.servicePrice + this.addOnPrice;

                    this.totalDuration = this.serviceDuration + this.addOnDuration;
                },

                serviceChanged() {
                    this.selectedTime = '';

                    this.updateService();
                    this.updateTotals();

                    this.loadSlots();
                },

                addOnChanged() {
                    this.selectedTime = '';

                    this.updateAddOn();
                    this.updateTotals();

                    this.loadSlots();
                },

                therapistChanged() {
                    this.selectedTime = '';

                    this.updateTherapist();

                    this.loadSlots();
                },

                /**
                 * Called when appointment date changes.
                 */
                async dateChanged() {
                    this.selectedTime = '';

                    this.slots = [];
                    this.slotsLoaded = false;
                    this.slotError = '';

                    // Keep the previous therapist ID temporarily.
                    // loadTherapists() will retain it only if still eligible.
                    await this.loadTherapists();

                    if (this.therapistId && this.serviceId) {
                        await this.loadSlots();
                    }
                },

                /**
                 * Fetch therapists assigned and available on the selected date.
                 */
                async loadTherapists() {
                    if (!this.appointmentDate) {
                        this.availableTherapists = [];
                        this.therapistsLoaded = false;
                        this.therapistId = '';
                        this.therapistName = '';

                        return;
                    }

                    const requestNumber = ++this.therapistRequestNumber;

                    this.loadingTherapists = true;
                    this.therapistsLoaded = false;

                    this.slotError = '';
                    this.selectedTime = '';

                    const previousTherapistId = this.therapistId;

                    try {
                        const params = new URLSearchParams({
                            appointment_date: this.appointmentDate,
                        });

                        const response = await fetch(
                            `{{ route('staff.quick-book.available-therapists') }}?${params.toString()}`, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            }
                        );

                        const data = await response.json();

                        if (requestNumber !== this.therapistRequestNumber) {
                            return;
                        }

                        if (!response.ok) {
                            throw new Error(
                                data.message || 'Unable to load therapists.'
                            );
                        }

                        this.availableTherapists = Array.isArray(data.therapists) ?
                            data.therapists : [];

                        const select = document.getElementById('therapist_id');

                        if (select) {
                            select.replaceChildren(
                                new Option('Select a therapist', '')
                            );

                            this.availableTherapists.forEach(therapist => {
                                select.add(
                                    new Option(
                                        therapist.name,
                                        String(therapist.id)
                                    )
                                );
                            });
                        }

                        const previousStillAvailable = this.availableTherapists.some(
                            therapist =>
                            String(therapist.id) === String(previousTherapistId)
                        );

                        if (previousStillAvailable) {
                            this.therapistId = String(previousTherapistId);

                            if (select) {
                                select.value = this.therapistId;
                            }
                        } else {
                            this.therapistId = '';
                            this.therapistName = '';

                            if (select) {
                                select.value = '';
                            }
                        }

                        this.updateTherapist();

                        this.therapistsLoaded = true;

                    } catch (error) {
                        if (requestNumber !== this.therapistRequestNumber) {
                            return;
                        }

                        console.error(error);

                        this.availableTherapists = [];
                        this.therapistId = '';
                        this.therapistName = '';

                        const select = document.getElementById('therapist_id');

                        if (select) {
                            select.replaceChildren(
                                new Option('Unable to load therapists', '')
                            );
                        }

                        this.slotError =
                            error.message || 'Unable to load therapists.';

                        this.therapistsLoaded = true;

                    } finally {
                        if (requestNumber === this.therapistRequestNumber) {
                            this.loadingTherapists = false;
                        }
                    }
                },

                /**
                 * Fetch available appointment slots.
                 */
                async loadSlots() {
                    this.updateService();
                    this.updateAddOn();
                    this.updateTherapist();

                    const requestNumber = ++this.slotRequestNumber;

                    this.selectedTime = '';
                    this.slots = [];
                    this.slotsLoaded = false;
                    this.slotError = '';

                    if (
                        !this.serviceId ||
                        !this.therapistId ||
                        !this.appointmentDate
                    ) {
                        this.loadingSlots = false;
                        return;
                    }

                    this.loadingSlots = true;

                    try {
                        const params = new URLSearchParams({
                            therapist_id: this.therapistId,
                            service_id: this.serviceId,
                            appointment_date: this.appointmentDate,
                        });

                        if (this.addOnId) {
                            params.set('add_on_id', this.addOnId);
                        }

                        const response = await fetch(
                            `{{ route('staff.quick-book.available-slots') }}?${params.toString()}`, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            }
                        );

                        const data = await response.json();

                        if (requestNumber !== this.slotRequestNumber) {
                            return;
                        }

                        if (!response.ok) {
                            throw new Error(
                                data.message || 'Unable to load available times.'
                            );
                        }

                        this.slots = Array.isArray(data.slots) ?
                            data.slots : [];

                        this.slotsLoaded = true;

                    } catch (error) {
                        if (requestNumber !== this.slotRequestNumber) {
                            return;
                        }

                        console.error(error);

                        this.slotError =
                            error.message || 'Unable to load available times.';

                        this.slotsLoaded = true;

                    } finally {
                        if (requestNumber === this.slotRequestNumber) {
                            this.loadingSlots = false;
                        }
                    }
                },

                selectSlot(slot) {
                    if (!slot || slot.status !== 'available') {
                        return;
                    }

                    this.selectedTime = slot.time;
                },

                get earlySlots() {
                    return this.slots.filter(slot => {
                        const hour = parseInt(slot.time.split(':')[0], 10);

                        return hour >= 0 && hour < 1;
                    });
                },

                get mainSlots() {
                    return this.slots.filter(slot => {
                        const hour = parseInt(slot.time.split(':')[0], 10);

                        return hour >= 13;
                    });
                },

                get availableSlots() {
                    return this.slots;
                },

                get selectedLabel() {
                    if (!this.selectedTime) {
                        return '';
                    }

                    const slot = this.slots.find(
                        item => item.time === this.selectedTime
                    );

                    return slot ? slot.label : this.selectedTime;
                },

                get formattedDate() {
                    if (!this.appointmentDate) {
                        return '';
                    }

                    const date = new Date(
                        this.appointmentDate + 'T00:00:00'
                    );

                    return date.toLocaleDateString('en-PH', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                    });
                },
            };
        }
    </script>
@endsection
