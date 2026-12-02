@extends('layouts.user')

@section('title', 'Padayon Massage Center - Reschedule Appointment')

@section('content')

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <div class="p-4 sm:p-6" x-data="rescheduleAppointment(
        @js(old('appointment_date', '')),
        @js(old('therapist_id', '')),
        @js(old('appointment_time', ''))
    )">

        {{-- PAGE HEADER --}}
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800">
                Reschedule Appointment
            </h2>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">



            {{-- RESCHEDULE FORM --}}
            <div class="lg:col-span-2">

                <form method="POST" action="{{ route('user.appointments.reschedule.update', $appointment->id) }}"
                    @submit="if (!canSubmit()) { $event.preventDefault(); return; } submitting = true"
                    class="bg-white rounded-2xl border border-gray-200 shadow-sm">

                    @csrf
                    @method('PUT')

                    {{-- FORM HEADER --}}
                    <div class="px-5 py-4 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-800">
                            Complete each step to reschedule your appointment.
                        </h3>
                    </div>

                    {{-- STEP PROGRESS --}}
                    <div class="px-5 pt-5">

                        <div class="flex items-center justify-between mb-3">

                            <div>

                                <p class="text-sm font-bold text-gray-800 mt-1">
                                    Step <span x-text="currentStep"></span> of 3
                                </p>
                            </div>

                            <span class="text-xs font-semibold text-[#849753]" x-text="stepTitle">
                            </span>

                        </div>

                        <div class="flex items-center gap-2">

                            <template x-for="step in [1, 2, 3]" :key="step">
                                <div class="h-2 flex-1 rounded-full transition-all duration-300"
                                    :class="currentStep >= step ? 'bg-[#849753]' : 'bg-gray-200'">
                                </div>
                            </template>

                        </div>

                        <div class="grid grid-cols-3 gap-2 mt-3 text-center">

                            <div>
                                <span class="text-xs font-semibold"
                                    :class="currentStep >= 1 ? 'text-[#849753]' : 'text-gray-400'">
                                    1. Date
                                </span>
                            </div>

                            <div>
                                <span class="text-xs font-semibold"
                                    :class="currentStep >= 2 ? 'text-[#849753]' : 'text-gray-400'">
                                    2. Therapist
                                </span>
                            </div>

                            <div>
                                <span class="text-xs font-semibold"
                                    :class="currentStep >= 3 ? 'text-[#849753]' : 'text-gray-400'">
                                    3. Schedule
                                </span>
                            </div>

                        </div>

                    </div>

                    {{-- STEP CONTENT --}}
                    <div class="p-5">

                        {{-- ========================================= --}}
                        {{-- STEP 1: DATE --}}
                        {{-- ========================================= --}}
                        <section x-show="currentStep === 1" x-cloak>

                            <div class="flex items-center gap-3 mb-5">

                                <span
                                    class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F4EDDB] text-[#849753]">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>

                                <div>
                                    <h4 class="font-bold text-gray-800">
                                        Choose Appointment Date
                                    </h4>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Select your preferred new appointment date.
                                    </p>
                                </div>

                            </div>

                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                New Appointment Date
                            </label>

                            <input type="date" name="appointment_date" x-model="selectedDate" @change="dateChanged()"
                                min="{{ now('Asia/Manila')->format('Y-m-d') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-[#849753] focus:ring-[#849753]"
                                required>

                            @error('appointment_date')
                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                            {{-- THERAPIST LOADING STATUS --}}
                            <div x-show="selectedDate && loadingTherapists" x-cloak
                                class="mt-4 rounded-xl border border-gray-200 p-4 flex items-center gap-3">

                                <i class="fas fa-spinner fa-spin text-[#849753]"></i>

                                <p class="text-sm text-gray-500">
                                    Checking therapists assigned to your selected date...
                                </p>

                            </div>

                            {{-- THERAPIST ERROR --}}
                            <div x-show="selectedDate && !loadingTherapists && therapistsError" x-cloak
                                class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">

                                <p class="text-sm text-red-700" x-text="therapistsError"></p>

                                <button type="button" @click="loadTherapists()"
                                    class="text-sm font-semibold text-red-700 hover:underline mt-2">
                                    Try Again
                                </button>

                            </div>

                            {{-- NO THERAPISTS --}}
                            <div x-show="selectedDate && !loadingTherapists && !therapistsError && therapists.length === 0"
                                x-cloak class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">

                                <p class="text-sm font-medium text-gray-700">
                                    <i class="fas fa-user-clock text-gray-400 mr-1"></i>
                                    No therapists assigned
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    There are currently no therapists assigned to this week.
                                    Please choose another date.
                                </p>

                            </div>

                        </section>


                        {{-- ========================================= --}}
                        {{-- STEP 2: THERAPIST --}}
                        {{-- ========================================= --}}
                        <section x-show="currentStep === 2" x-cloak>

                            <div class="flex items-center gap-3 mb-5">

                                <span
                                    class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F4EDDB] text-[#849753]">
                                    <i class="fas fa-user-check"></i>
                                </span>

                                <div>
                                    <h4 class="font-bold text-gray-800">
                                        Choose Assigned Therapist
                                    </h4>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Select a therapist assigned to your chosen week.
                                    </p>
                                </div>

                            </div>

                            {{-- SELECTED DATE SUMMARY --}}
                            <div class="rounded-xl bg-gray-50 border border-gray-200 p-3 mb-4">

                                <p class="text-xs text-gray-400 uppercase font-semibold">
                                    Selected Date
                                </p>

                                <p class="text-sm font-semibold text-gray-800 mt-1" x-text="formattedDate()">
                                </p>

                                <button type="button" @click="previousStep()"
                                    class="text-xs text-[#849753] font-semibold hover:underline mt-2">
                                    <i class="fas fa-edit mr-1"></i>
                                    Change Date
                                </button>

                            </div>

                            {{-- LOADING THERAPISTS --}}
                            <div x-show="loadingTherapists" x-cloak
                                class="rounded-xl border border-gray-200 p-6 text-center">

                                <i class="fas fa-spinner fa-spin text-[#849753] text-xl"></i>

                                <p class="text-sm text-gray-500 mt-2">
                                    Loading therapists assigned to this week...
                                </p>

                            </div>

                            {{-- THERAPIST ERROR --}}
                            <div x-show="!loadingTherapists && therapistsError" x-cloak
                                class="rounded-xl border border-red-200 bg-red-50 p-4">

                                <p class="text-sm text-red-700" x-text="therapistsError"></p>

                                <button type="button" @click="loadTherapists()"
                                    class="text-sm font-semibold text-red-700 hover:underline mt-2">
                                    Try Again
                                </button>

                            </div>

                            {{-- NO THERAPISTS --}}
                            <div x-show="!loadingTherapists && !therapistsError && therapists.length === 0" x-cloak
                                class="rounded-xl border border-gray-200 bg-gray-50 p-5 text-center">

                                <i class="fas fa-user-clock text-gray-400 text-2xl"></i>

                                <p class="text-sm font-medium text-gray-700 mt-2">
                                    No therapists assigned
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    Please go back and choose another date.
                                </p>

                            </div>

                            {{-- THERAPIST LIST --}}
                            <div x-show="!loadingTherapists && !therapistsError && therapists.length > 0" x-cloak
                                class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                <template x-for="therapist in therapists" :key="therapist.id">

                                    <label
                                        class="relative flex items-center gap-3 rounded-xl border p-4 cursor-pointer transition"
                                        :class="String(selectedTherapistId) === String(therapist.id) ?
                                            'border-[#849753] bg-[#F4EDDB]' :
                                            'border-gray-200 hover:border-[#849753] hover:bg-gray-50'">

                                        <input type="radio" name="therapist_selection" :value="therapist.id"
                                            x-model="selectedTherapistId" @change="therapistChanged()"
                                            class="text-[#849753] focus:ring-[#849753]">

                                        {{-- THERAPIST IMAGE --}}
                                        <div class="w-14 h-14 rounded-full bg-gray-100 overflow-hidden shrink-0">

                                            <template x-if="therapist.image">
                                                <img :src="'/storage/' + therapist.image" :alt="therapist.name"
                                                    class="w-full h-full object-cover">
                                            </template>

                                            <template x-if="!therapist.image">
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i class="fas fa-user text-gray-400 text-xl"></i>
                                                </div>
                                            </template>

                                        </div>

                                        <div class="min-w-0 flex-1">

                                            <p class="font-semibold text-gray-800 truncate" x-text="therapist.name">
                                            </p>

                                            <p class="text-xs text-[#849753] font-medium mt-1">
                                                Assigned for this week
                                            </p>

                                        </div>

                                        <i x-show="String(selectedTherapistId) === String(therapist.id)"
                                            class="fas fa-check-circle text-[#849753] absolute top-3 right-3">
                                        </i>

                                    </label>

                                </template>

                            </div>

                            @error('therapist_id')
                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                            {{-- SLOT LOADING STATUS --}}
                            <div x-show="selectedTherapistId && loadingSlots" x-cloak
                                class="mt-4 rounded-xl border border-gray-200 p-4 flex items-center gap-3">

                                <i class="fas fa-spinner fa-spin text-[#849753]"></i>

                                <p class="text-sm text-gray-500">
                                    Checking this therapist's schedule...
                                </p>

                            </div>

                        </section>


                        {{-- ========================================= --}}
                        {{-- STEP 3: AVAILABLE SCHEDULE --}}
                        {{-- ========================================= --}}
                        <section x-show="currentStep === 3" x-cloak>

                            <div class="flex items-center gap-3 mb-5">

                                <span
                                    class="flex items-center justify-center w-10 h-10 rounded-xl bg-[#F4EDDB] text-[#849753]">
                                    <i class="fas fa-clock"></i>
                                </span>

                                <div>
                                    <h4 class="font-bold text-gray-800">
                                        Choose Available Schedule
                                    </h4>

                                    <p class="text-xs text-gray-500 mt-1">
                                        Select an available time for your appointment.
                                    </p>
                                </div>

                            </div>

                            {{-- SELECTED DATE AND THERAPIST --}}
                            <div class="rounded-xl bg-[#F4EDDB] border border-[#849753]/20 p-4 mb-4">

                                <div class="mb-3">
                                    <p class="text-xs uppercase font-semibold text-[#6F4E37]">
                                        Selected Date
                                    </p>

                                    <p class="text-sm font-semibold text-gray-800 mt-1" x-text="formattedDate()">
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-3">

                                    <div>
                                        <p class="text-xs uppercase font-semibold text-[#6F4E37]">
                                            Selected Therapist
                                        </p>

                                        <p class="font-semibold text-gray-800 mt-1" x-text="selectedTherapistName">
                                        </p>
                                    </div>

                                    <button type="button" @click="changeTherapist()"
                                        class="text-xs font-semibold text-[#849753] hover:underline shrink-0">
                                        Change
                                    </button>

                                </div>

                            </div>

                            {{-- LOADING SLOTS --}}
                            <div x-show="loadingSlots" x-cloak class="rounded-xl border border-gray-200 p-6 text-center">

                                <i class="fas fa-spinner fa-spin text-[#849753] text-xl"></i>

                                <p class="text-sm text-gray-500 mt-2">
                                    Checking available schedules...
                                </p>

                            </div>

                            {{-- SLOT ERROR --}}
                            <div x-show="!loadingSlots && slotsError" x-cloak
                                class="rounded-xl border border-red-200 bg-red-50 p-4">

                                <p class="text-sm text-red-700" x-text="slotsError"></p>

                                <button type="button" @click="loadSlots()"
                                    class="text-sm font-semibold text-red-700 hover:underline mt-2">
                                    Try Again
                                </button>

                            </div>

                            {{-- NO SLOTS --}}
                            <div x-show="!loadingSlots && !slotsError && slots.length === 0" x-cloak
                                class="rounded-xl border border-gray-200 bg-gray-50 p-6 text-center">

                                <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>

                                <p class="text-sm font-medium text-gray-700 mt-2">
                                    No available schedules
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    This therapist has no available schedule for the selected date.
                                    Please choose another date or therapist.
                                </p>

                            </div>

                            {{-- SLOT LEGEND --}}
                            <div x-show="!loadingSlots && !slotsError && slots.length > 0" x-cloak
                                class="flex flex-wrap items-center gap-4 mb-4">

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-[#849753]"></span>
                                    <span class="text-xs text-gray-600">Available</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                    <span class="text-xs text-gray-600">Booked</span>
                                </div>

                            </div>

                            {{-- ALL TIME SLOTS --}}
                            <div x-show="!loadingSlots && !slotsError && slots.length > 0" x-cloak
                                class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">

                                <template x-for="slot in slots" :key="slot.start">

                                    <button type="button" @click="if (slot.available === true) selectedTime = slot.start"
                                        :disabled="slot.available !== true"
                                        :class="slot.available !== true ?
                                            'border-red-200 bg-red-50 text-red-500 cursor-not-allowed opacity-90' :
                                            selectedTime === slot.start ?
                                            'border-[#849753] bg-[#849753] text-white' :
                                            'border-gray-200 bg-white text-gray-700 hover:border-[#849753] hover:bg-[#F4EDDB]'"
                                        class="rounded-xl border p-4 text-center transition">

                                        <span class="block font-semibold" x-text="slot.label"></span>

                                        <span class="block text-xs mt-1 font-medium"
                                            :class="slot.available !== true ?
                                                'text-red-500' :
                                                selectedTime === slot.start ?
                                                'text-white/80' :
                                                'text-[#849753]'"
                                            x-text="slot.available === true ? 'Available' : 'Booked'">
                                        </span>

                                        <span x-show="selectedTime === slot.start && slot.available === true"
                                            class="block text-xs mt-2 font-semibold">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Selected
                                        </span>

                                    </button>

                                </template>

                            </div>

                            {{-- ALL SLOTS ARE BOOKED --}}
                            <div x-show="!loadingSlots && !slotsError && slots.length > 0 && !slots.some(slot => slot.available === true)"
                                x-cloak class="rounded-xl border border-red-200 bg-red-50 p-4 mt-4">

                                <p class="text-sm font-semibold text-red-700">
                                    All schedules are booked
                                </p>

                                <p class="text-xs text-red-600 mt-1">
                                    This therapist has no available time slots for the selected date.
                                    Please choose another date or therapist.
                                </p>

                            </div>

                            {{-- NEW SCHEDULE SUMMARY --}}
                            <div x-show="selectedTime && canSelectTime()" x-cloak
                                class="rounded-xl bg-[#F4EDDB] border border-[#849753]/20 p-4 mt-5">

                                <p class="text-xs uppercase font-semibold text-[#6F4E37]">
                                    New Appointment Schedule
                                </p>

                                <p class="text-sm font-semibold text-gray-700 mt-2">
                                    Therapist:
                                    <span x-text="selectedTherapistName"></span>
                                </p>

                                <p class="text-lg font-bold text-gray-800 mt-1" x-text="formattedSchedule()">
                                </p>

                            </div>

                            {{-- HIDDEN FORM VALUES --}}
                            <input type="hidden" name="appointment_time" :value="selectedTime">

                            <input type="hidden" name="therapist_id" :value="selectedTherapistId">

                            @error('appointment_time')
                                <p class="text-sm text-red-600 mt-2">
                                    {{ $message }}
                                </p>
                            @enderror

                        </section>


                        {{-- SERVER APPOINTMENT ERROR --}}
                        @if ($errors->has('appointment'))
                            <div class="rounded-xl bg-red-50 border border-red-200 p-4 mt-5">
                                <p class="text-sm text-red-700">
                                    {{ $errors->first('appointment') }}
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- FOOTER NAVIGATION --}}
                    <div class="px-5 py-4 border-t border-gray-100">

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">

                            {{-- CANCEL / BACK --}}
                            <div>

                                <a x-show="currentStep === 1" href="{{ route('user.my-appointments') }}"
                                    class="inline-flex justify-center items-center rounded-xl border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 w-full sm:w-auto">
                                    <i class="fas fa-times mr-2"></i>
                                    Cancel
                                </a>

                                <button x-show="currentStep > 1" x-cloak type="button" @click="previousStep()"
                                    class="inline-flex justify-center items-center rounded-xl border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 w-full sm:w-auto">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Back
                                </button>

                            </div>

                            {{-- CONTINUE / SUBMIT --}}
                            <div>

                                {{-- STEP 1 CONTINUE --}}
                                <button x-show="currentStep === 1" type="button" @click="nextToTherapist()"
                                    :disabled="!canGoToTherapist()"
                                    class="inline-flex justify-center items-center rounded-xl bg-[#849753] px-6 py-2.5 text-white text-sm font-medium hover:bg-[#6F4E37] transition disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto">

                                    Continue
                                    <i class="fas fa-arrow-right ml-2"></i>

                                </button>

                                {{-- STEP 2 CONTINUE --}}
                                <button x-show="currentStep === 2" x-cloak type="button" @click="nextToSchedule()"
                                    :disabled="!canGoToSchedule()"
                                    class="inline-flex justify-center items-center rounded-xl bg-[#849753] px-6 py-2.5 text-white text-sm font-medium hover:bg-[#6F4E37] transition disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto">

                                    Continue
                                    <i class="fas fa-arrow-right ml-2"></i>

                                </button>

                                {{-- STEP 3 SUBMIT --}}
                                <button x-show="currentStep === 3" x-cloak type="submit" :disabled="!canSubmit()"
                                    class="inline-flex justify-center items-center rounded-xl bg-[#849753] px-6 py-2.5 text-white text-sm font-medium hover:bg-[#6F4E37] transition disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto">

                                    <span x-show="!submitting">
                                        <i class="fas fa-check mr-1"></i>
                                        Confirm Reschedule
                                    </span>

                                    <span x-show="submitting" x-cloak>
                                        <i class="fas fa-spinner fa-spin mr-1"></i>
                                        Rescheduling...
                                    </span>

                                </button>

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            {{-- CURRENT APPOINTMENT INFORMATION --}}
            <div class="lg:col-span-1">

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                    <div class="px-5 py-4 border-b border-gray-100">
                        <p class="text-xs font-semibold text-[#849753] uppercase tracking-wide">
                            Current Appointment
                        </p>

                        <h3 class="text-lg font-bold text-gray-800 mt-1">
                            Appointment #{{ $appointment->id }}
                        </h3>
                    </div>

                    <div class="p-5 space-y-4">

                        {{-- SERVICE --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Service
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $appointment->service?->name ?? 'N/A' }}
                            </p>
                        </div>

                        {{-- CURRENT THERAPIST --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Current Therapist
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $appointment->therapist?->name ?? 'N/A' }}
                            </p>
                        </div>

                        {{-- DURATION --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Duration
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ (int) $appointment->service_duration_minutes + (int) $appointment->addons_duration_minutes }}
                                minutes
                            </p>
                        </div>

                        {{-- ADD-ON --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Add-on
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $appointment->addOn?->name ?? 'None' }}
                            </p>
                        </div>

                        {{-- CURRENT DATE --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Current Date
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $appointment->appointment_date?->format('F j, Y') }}
                            </p>
                        </div>

                        {{-- CURRENT TIME --}}
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Current Time
                            </p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                -
                                {{ \Carbon\Carbon::parse($appointment->appointment_end_time)->format('g:i A') }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- RESCHEDULING INFORMATION --}}
                <div class="mt-4 rounded-2xl border border-[#849753]/20 bg-[#F4EDDB] p-4">

                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-[#849753] mt-0.5"></i>

                        <div>
                            <p class="text-sm font-semibold text-[#6F4E37]">
                                Rescheduling Reminder
                            </p>

                            <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                                You can only reschedule this appointment once.
                                Your existing appointment will remain unchanged
                                until your new schedule is successfully confirmed.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <script>
        function rescheduleAppointment(oldDate = '', oldTherapistId = '', oldTime = '') {
            return {
                // WIZARD
                currentStep: 1,

                // SELECTED VALUES
                selectedDate: oldDate,
                selectedTherapistId: '',
                selectedTime: '',

                // DATA
                therapists: [],
                slots: [],

                // LOADING
                loadingTherapists: false,
                loadingSlots: false,

                // ERRORS
                therapistsError: '',
                slotsError: '',

                submitting: false,

                // REQUEST TRACKING
                therapistRequestId: 0,
                slotRequestId: 0,

                // API URLS
                availableTherapistsUrl: @js(route('user.appointments.availableRescheduleTherapists', $appointment->id)),

                availableSlotsUrl: @js(route('user.appointments.reschedule.slots', $appointment->id)),

                // SELECTED THERAPIST
                get selectedTherapist() {
                    return this.therapists.find(
                        therapist => String(therapist.id) === String(this.selectedTherapistId)
                    ) ?? null;
                },

                get selectedTherapistName() {
                    return this.selectedTherapist?.name ?? '';
                },

                // STEP TITLE
                get stepTitle() {
                    return {
                        1: 'Select Date',
                        2: 'Select Therapist',
                        3: 'Select Schedule'
                    } [this.currentStep];
                },

                // INITIALIZATION
                async init() {
                    if (!this.selectedDate) {
                        return;
                    }

                    const previousTherapistId = oldTherapistId;
                    const previousTime = oldTime;

                    await this.loadTherapists(previousTherapistId);

                    if (this.selectedTherapistId) {
                        await this.loadSlots(previousTime);

                        // Restore the previous step after validation errors.
                        this.currentStep = 3;
                    } else if (this.therapists.length > 0) {
                        this.currentStep = 2;
                    }
                },

                // STEP 1 VALIDATION
                canGoToTherapist() {
                    return Boolean(
                        this.selectedDate &&
                        this.therapists.length > 0 &&
                        !this.loadingTherapists &&
                        !this.therapistsError
                    );
                },

                // STEP 2 VALIDATION
                canGoToSchedule() {
                    return Boolean(
                        this.selectedDate &&
                        this.selectedTherapistId &&
                        this.selectedTherapist &&
                        !this.loadingTherapists &&
                        !this.loadingSlots
                    );
                },

                // STEP 3 VALIDATION
                canSubmit() {
                    return Boolean(
                        this.currentStep === 3 &&
                        this.selectedDate &&
                        this.selectedTherapistId &&
                        this.selectedTime &&
                        this.selectedTherapist &&
                        this.canSelectTime() &&
                        !this.loadingTherapists &&
                        !this.loadingSlots &&
                        !this.submitting
                    );
                },

                canSelectTime() {
                    return Boolean(
                        this.selectedTime &&
                        this.slots.some(slot =>
                            slot.start === this.selectedTime &&
                            slot.available === true
                        )
                    );
                },

                // STEP NAVIGATION
                async nextToTherapist() {
                    if (!this.canGoToTherapist()) {
                        return;
                    }

                    this.currentStep = 2;
                },

                async nextToSchedule() {
                    if (!this.canGoToSchedule()) {
                        return;
                    }

                    this.currentStep = 3;
                },

                previousStep() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                    }
                },

                // DATE CHANGED
                async dateChanged() {
                    this.currentStep = 1;

                    this.selectedTherapistId = '';
                    this.selectedTime = '';

                    this.therapists = [];
                    this.slots = [];

                    this.therapistsError = '';
                    this.slotsError = '';

                    // Invalidate previous requests.
                    this.therapistRequestId++;
                    this.slotRequestId++;

                    if (!this.selectedDate) {
                        this.loadingTherapists = false;
                        this.loadingSlots = false;
                        return;
                    }

                    await this.loadTherapists();
                },

                // LOAD ASSIGNED THERAPISTS
                async loadTherapists(preserveTherapistId = '') {
                    const requestId = ++this.therapistRequestId;

                    this.therapists = [];
                    this.therapistsError = '';

                    this.selectedTherapistId = '';
                    this.selectedTime = '';

                    this.slots = [];
                    this.slotsError = '';

                    this.slotRequestId++;
                    this.loadingSlots = false;

                    if (!this.selectedDate) {
                        this.loadingTherapists = false;
                        return;
                    }

                    this.loadingTherapists = true;

                    try {
                        const url = new URL(
                            this.availableTherapistsUrl,
                            window.location.origin
                        );

                        url.searchParams.set('date', this.selectedDate);

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });

                        let data;

                        try {
                            data = await response.json();
                        } catch (error) {
                            throw new Error('The server returned an invalid response.');
                        }

                        if (!response.ok) {
                            throw new Error(
                                data?.message ?? 'Unable to load assigned therapists.'
                            );
                        }

                        if (requestId !== this.therapistRequestId) {
                            return;
                        }

                        this.therapists = Array.isArray(data) ? data : [];

                        if (preserveTherapistId) {
                            const matchingTherapist = this.therapists.find(
                                therapist =>
                                String(therapist.id) === String(preserveTherapistId)
                            );

                            if (matchingTherapist) {
                                this.selectedTherapistId = matchingTherapist.id;
                            }
                        }

                    } catch (error) {
                        if (requestId !== this.therapistRequestId) {
                            return;
                        }

                        console.error('Therapist loading error:', error);

                        this.therapists = [];
                        this.selectedTherapistId = '';

                        this.therapistsError =
                            error.message ?? 'Unable to load therapists. Please try again.';

                    } finally {
                        if (requestId === this.therapistRequestId) {
                            this.loadingTherapists = false;
                        }
                    }
                },

                // THERAPIST CHANGED
                async therapistChanged() {
                    this.selectedTime = '';
                    this.slots = [];
                    this.slotsError = '';

                    this.slotRequestId++;

                    if (!this.selectedTherapistId) {
                        this.loadingSlots = false;
                        return;
                    }

                    await this.loadSlots();
                },

                // CHANGE THERAPIST FROM STEP 3
                async changeTherapist() {
                    this.selectedTherapistId = '';
                    this.selectedTime = '';

                    this.slots = [];
                    this.slotsError = '';

                    this.slotRequestId++;
                    this.loadingSlots = false;

                    this.currentStep = 2;
                },

                // LOAD AVAILABLE AND BOOKED SLOTS
                async loadSlots(preserveTime = '') {
                    const requestId = ++this.slotRequestId;

                    this.selectedTime = '';
                    this.slots = [];
                    this.slotsError = '';

                    if (!this.selectedDate || !this.selectedTherapistId) {
                        this.loadingSlots = false;
                        return;
                    }

                    this.loadingSlots = true;

                    try {
                        const url = new URL(
                            this.availableSlotsUrl,
                            window.location.origin
                        );

                        url.searchParams.set('date', this.selectedDate);

                        url.searchParams.set(
                            'therapist_id',
                            this.selectedTherapistId
                        );

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });

                        let data;

                        try {
                            data = await response.json();
                        } catch (error) {
                            throw new Error('The server returned an invalid response.');
                        }

                        if (!response.ok) {
                            throw new Error(
                                data?.message ?? 'Unable to load available schedules.'
                            );
                        }

                        if (requestId !== this.slotRequestId) {
                            return;
                        }

                        this.slots = Array.isArray(data) ? data : [];

                        if (preserveTime) {
                            const matchingSlot = this.slots.find(
                                slot =>
                                slot.start === preserveTime &&
                                slot.available === true
                            );

                            if (matchingSlot) {
                                this.selectedTime = matchingSlot.start;
                            }
                        }

                    } catch (error) {
                        if (requestId !== this.slotRequestId) {
                            return;
                        }

                        console.error('Schedule loading error:', error);

                        this.slots = [];

                        this.slotsError =
                            error.message ?? 'Unable to load schedules. Please try again.';

                    } finally {
                        if (requestId === this.slotRequestId) {
                            this.loadingSlots = false;
                        }
                    }
                },

                // DATE FORMATTING
                formattedDate() {
                    if (!this.selectedDate) {
                        return '';
                    }

                    const date = new Date(this.selectedDate + 'T00:00:00');

                    return date.toLocaleDateString('en-US', {
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric'
                    });
                },

                // SCHEDULE FORMATTING
                formattedSchedule() {
                    if (!this.selectedDate || !this.selectedTime) {
                        return '';
                    }

                    const slot = this.slots.find(
                        item => item.start === this.selectedTime
                    );

                    return slot ?
                        `${this.formattedDate()} • ${slot.label}` :
                        this.formattedDate();
                }
            };
        }
    </script>

@endsection
