@extends('layouts.user')

@section('title', 'Padayon Massage Center - Appointments History')

@section('content')


    @php
        use App\Enums\Admin\Appointment\AppointmentStatus;
    @endphp

    <div class="p-4 sm:p-6" x-data="{
        showAppointmentModal: false,
        selectedAppointment: null,
    
        showTherapistChangeModal: false,
        therapistChangeAppointment: null,
        therapistChangeReason: '',
        availableTherapists: [],
        selectedTherapistId: '',
        loadingTherapists: false,
        confirmingTherapistChange: false,
        therapistChangeError: '',
        csrfToken: @js(csrf_token()),
    
        openAppointmentModal(appointment) {
            this.selectedAppointment = appointment;
            this.showAppointmentModal = true;
            document.body.classList.add('overflow-hidden');
        },
    
        closeAppointmentModal() {
            this.showAppointmentModal = false;
            this.selectedAppointment = null;
            document.body.classList.remove('overflow-hidden');
        },
    
        async openTherapistChangeModal(appointment) {
            this.therapistChangeAppointment = appointment;
            this.showTherapistChangeModal = true;
            this.therapistChangeReason = '';
            this.availableTherapists = [];
            this.selectedTherapistId = '';
            this.therapistChangeError = '';
            this.loadingTherapists = true;
    
            document.body.classList.add('overflow-hidden');
    
            try {
                const response = await fetch(appointment.therapistsUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
    
                const data = await response.json();
    
                if (!response.ok) {
                    throw new Error(data.message || 'Unable to load available therapists.');
                }
    
                this.therapistChangeReason = data.reason || 'No reason provided.';
                this.availableTherapists = data.therapists || [];
    
            } catch (error) {
                this.therapistChangeError = error.message;
            } finally {
                this.loadingTherapists = false;
            }
        },
    
        closeTherapistChangeModal() {
            if (this.confirmingTherapistChange) return;
    
            this.showTherapistChangeModal = false;
            this.therapistChangeAppointment = null;
            document.body.classList.remove('overflow-hidden');
        },
    
        async confirmTherapistChange() {
            if (!this.selectedTherapistId || this.confirmingTherapistChange) {
                return;
            }
    
            this.confirmingTherapistChange = true;
            this.therapistChangeError = '';
    
            try {
                const response = await fetch(this.therapistChangeAppointment.confirmUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        therapist_id: this.selectedTherapistId
                    })
                });
    
                const data = await response.json();
    
                if (!response.ok) {
                    const validationMessage = data.errors ?
                        Object.values(data.errors).flat()[0] :
                        null;
    
                    throw new Error(validationMessage || data.message || 'Unable to confirm the therapist change.');
                }
    
                window.location.reload();
    
            } catch (error) {
                this.therapistChangeError = error.message;
                this.confirmingTherapistChange = false;
            }
        }
    }"
        @keydown.escape.window="
    if (showTherapistChangeModal) {
        closeTherapistChangeModal();
    } else {
        closeAppointmentModal();
    }
">

        <div class="mb-6">

            <a href="{{ route('user.my-appointments') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                My Appointments
            </a>

            <a href="{{ route('user.payment-history') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                My Payments

            </a>
        </div>
        {{-- PAGE HEADER --}}
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800">
                My Appointments
            </h2>
        </div>



        {{-- FILTERS --}}
        <form method="GET" action="{{ route('user.my-appointments') }}"
            class="bg-white rounded-2xl  border-4 border-[#849753] shadow-sm p-4 sm:p-5 mb-6">

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                {{-- SEARCH --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Search
                    </label>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Service, therapist, ID"
                        oninput="clearTimeout(this.searchTimer); this.searchTimer = setTimeout(() => this.form.submit(), 500)"
                        class="w-full rounded-xl border-2 border-[#849753] focus:border-[#849753] focus:ring-[#849753]">
                </div>


                {{-- APPOINTMENT DATE --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Appointment Date
                    </label>

                    <input type="date" name="appointment_date" value="{{ request('appointment_date') }}"
                        onchange="this.form.submit()"
                        class="w-full rounded-xl border-2 border-[#849753] focus:border-[#849753] focus:ring-[#849753]">
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Status
                    </label>

                    <select name="status" onchange="this.form.submit()"
                        class="w-full rounded-xl border-2 border-[#849753] focus:border-[#849753] focus:ring-[#849753]">

                        <option value="">All Appointment Status</option>

                        <option value="{{ AppointmentStatus::PENDING->value }}" @selected(request('status') === AppointmentStatus::PENDING->value)>
                            {{ AppointmentStatus::PENDING->label() }}
                        </option>

                        <option value="{{ AppointmentStatus::CONFIRMED->value }}" @selected(request('status') === AppointmentStatus::CONFIRMED->value)>
                            {{ AppointmentStatus::CONFIRMED->label() }}
                        </option>

                        <option value="{{ AppointmentStatus::REJECTED->value }}" @selected(request('status') === AppointmentStatus::REJECTED->value)>
                            {{ AppointmentStatus::REJECTED->label() }}
                        </option>

                        <option value="{{ AppointmentStatus::CANCELLED->value }}" @selected(request('status') === AppointmentStatus::CANCELLED->value)>
                            {{ AppointmentStatus::CANCELLED->label() }}
                        </option>

                        <option value="{{ AppointmentStatus::NO_SHOW->value }}" @selected(request('status') === AppointmentStatus::NO_SHOW->value)>
                            {{ AppointmentStatus::NO_SHOW->label() }}
                        </option>

                        <option value="{{ AppointmentStatus::FAILED->value }}" @selected(request('status') === AppointmentStatus::FAILED->value)>
                            {{ AppointmentStatus::FAILED->label() }}
                        </option>

                    </select>
                </div>

                {{-- RESET --}}
                <div class="flex items-end">
                    <a href="{{ route('user.my-appointments') }}"
                        class="w-full text-center px-4 py-2.5 rounded-lg font-medium bg-[#849753]  hover:bg-[#6F4E37] text-white transition ">
                        Reset
                    </a>
                </div>


            </div>
        </form>

        {{-- APPOINTMENT TABLE --}}
        <div class="bg-white rounded-2xl  border-4 border-[#849753] shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">

            </div>

            @if ($appointments->isEmpty())

                <div class="py-16 text-center text-gray-400">

                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                        stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>

                    <p class="text-sm">
                        You have no appointments yet.
                    </p>

                </div>
            @else
                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead>
                            <tr class="bg-gray-50 text-left">

                                <th
                                    class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                    #
                                </th>

                                <th
                                    class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                    Appointment Date
                                </th>


                                <th
                                    class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                    Service
                                </th>

                                <th
                                    class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                    Add-on
                                </th>

                                <th
                                    class="px-5 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wide whitespace-nowrap border-b-2 border-[#849753]">
                                    Therapist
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

                            @foreach ($appointments as $appointment)
                                @php
                                    $status = $appointment->status;
                                @endphp

                                <tr class="appointment-row hover:bg-gray-50 transition align-top cursor-pointer"
                                    @click="openAppointmentModal({
                                    id: @js($appointment->id),
                                    date: @js($appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : 'N/A'),
                                    time: @js($appointment->appointment_time ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') : 'N/A'),
                                    endTime: @js($appointment->appointment_end_time ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A') : 'N/A'),
                                    serviceName: @js($appointment->service?->name ?? 'N/A'),
                                    serviceDescription: @js($appointment->service?->description ?? 'N/A'),
                                    serviceDuration: @js($appointment->service?->duration_minutes ?? '0'),
                                    servicePrice: @js(number_format($appointment->service_price ?? 0, 2)),
                                    level: @js($appointment->level ?? 'N/A'),
                                    addonName: @js($appointment->addOn?->name ?? 'None'),
                                    addonDuration: @js($appointment->addOn ? $appointment->addOn->duration_minutes . ' mins' : 'No add-on selected'),
                                    addonPrice: @js(number_format($appointment->addons_price ?? 0, 2)),
                                    therapist: @js($appointment->therapist?->name ?? 'N/A'),
                                    status: @js($status?->label() ?? 'N/A'),
                                    previousOperations: @js($appointment->has_previous_operations ?? 'N/A'),
                                    bodyProblem: @js($appointment->body_problem ?? 'N/A')
                                })">

                                    {{-- ID --}}
                                    <td class="px-5 py-4 text-gray-600 whitespace-nowrap border-b-2 border-[#849753]">
                                        {{ $appointment->id }}
                                    </td>

                                    {{-- DATE --}}
                                    <td class="px-5 py-4 text-gray-600 whitespace-nowrap border-b-2 border-[#849753]">
                                        {{ $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : 'N/A' }}
                                        <p>{{ $appointment->appointment_time
                                            ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                            : 'N/A' }}
                                            -
                                            {{ $appointment->appointment_end_time
                                                ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
                                                : 'N/A' }}
                                        </p>

                                    </td>

                                    {{-- SERVICE --}}
                                    <td class="px-5 py-4 text-gray-600 border-b-2 border-[#849753]">

                                        <div class="space-y-1 min-w-0">

                                            <p class="font-semibold text-gray-800 wrap-break-word">
                                                {{ $appointment->service?->name ?? 'N/A' }}
                                            </p>

                                            <p class="text-xs text-gray-500 wrap-break-word">
                                                {{ $appointment->service?->description ?? 'N/A' }}
                                            </p>

                                            <p class="text-xs text-gray-500">

                                                {{ $appointment->service?->duration_minutes ?? '0' }}
                                                Minutes
                                            </p>


                                        </div>

                                    </td>

                                    {{-- ADD-ON --}}
                                    <td class="px-5 py-4 text-gray-600 border-b-2 border-[#849753]">

                                        <div class="space-y-1 min-w-0">

                                            <p class="font-semibold text-gray-800 wrap-break-word">
                                                {{ $appointment->addOn?->name ?? 'None' }}
                                            </p>

                                            <p class="text-xs text-gray-500 wrap-break-word">
                                                {{ $appointment->addOn ? $appointment->addOn->duration_minutes . ' Minutes' : 'No add-on selected' }}
                                            </p>

                                        </div>

                                    </td>

                                    {{-- THERAPIST --}}
                                    <td class="px-5 py-4 border-b-2 border-[#849753]" @click.stop>

                                        <div class="flex items-center gap-2 min-w-0">

                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-800 wrap-break-word">
                                                    {{ $appointment->therapist?->name ?? 'N/A' }}
                                                </p>
                                            </div>

                                            @if ($appointment->therapist_change_status === 'pending')
                                                <button type="button"
                                                    title="A therapist change request is waiting for your response"
                                                    aria-label="View therapist change request"
                                                    @click.stop="openTherapistChangeModal({
                    id: @js($appointment->id),
                    therapistsUrl: @js(route('user.appointments.therapist-change.therapists', $appointment)),
                    confirmUrl: @js(route('user.appointments.therapist-change.confirm', $appointment))
                })"
                                                    class="relative inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700 hover:bg-amber-200 transition">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 9v3.75m0 3.75h.008M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.42 0z" />
                                                    </svg>
                                                </button>
                                            @endif

                                        </div>

                                        @if ($appointment->therapist_change_status === 'pending')
                                            <p class="mt-1 text-xs font-medium text-amber-700">
                                                Change request pending
                                            </p>
                                        @elseif ($appointment->therapist_change_status === 'completed')
                                            <p class="mt-1 text-xs font-medium text-green-700">
                                                Therapist changed
                                            </p>
                                        @endif

                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-5 py-4 border-b-2 border-[#849753]">

                                        @if ($status === AppointmentStatus::CONFIRMED)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-green-50 border border-green-200 text-green-700 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                {{ $status->label() }}
                                            </span>
                                        @elseif ($status === AppointmentStatus::PENDING)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>
                                                {{ $status->label() }}
                                            </span>
                                        @elseif ($status === AppointmentStatus::REJECTED)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-600 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                                {{ $status->label() }}
                                            </span>
                                        @elseif ($status === AppointmentStatus::CANCELLED)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-600 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                                {{ $status->label() }}
                                            </span>
                                        @elseif ($status === AppointmentStatus::NO_SHOW)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-600 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                                {{ $status->label() }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-600 text-xs font-semibold rounded-full whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                                                {{ $status?->label() ?? 'N/A' }}
                                            </span>
                                        @endif

                                    </td>

                                    {{-- ACTION --}}
                                    <td class="px-5 py-4 border-b-2 border-[#849753]" @click.stop>
                                        <div class="flex flex-col gap-2">


                                            @php
                                                $timezone = 'Asia/Manila';
                                                $now = now($timezone);

                                                $appointmentStart = null;
                                                $appointmentEnd = null;

                                                if (
                                                    $appointment->appointment_date &&
                                                    $appointment->appointment_time &&
                                                    $appointment->appointment_end_time
                                                ) {
                                                    $date = $appointment->appointment_date->format('Y-m-d');

                                                    $appointmentStart = \Carbon\Carbon::parse(
                                                        $date . ' ' . $appointment->appointment_time,
                                                        $timezone,
                                                    );

                                                    $appointmentEnd = \Carbon\Carbon::parse(
                                                        $date . ' ' . $appointment->appointment_end_time,
                                                        $timezone,
                                                    );

                                                    // Handle appointments crossing midnight.
                                                    if ($appointmentEnd->lessThanOrEqualTo($appointmentStart)) {
                                                        $appointmentEnd->addDay();
                                                    }
                                                }

                                                $isBeforeAppointment = $appointmentStart && $now->lt($appointmentStart);

                                                $isPendingBranch =
                                                    $status === AppointmentStatus::PENDING &&
                                                    $appointment->payment_method === 'branch';

                                                $isConfirmedGcash =
                                                    $status === AppointmentStatus::CONFIRMED &&
                                                    $appointment->payment_method === 'gcash';

                                                // Customer can reschedule confirmed GCash appointments once.
                                                $canReschedule =
                                                    $isConfirmedGcash &&
                                                    $isBeforeAppointment &&
                                                    !cache()->has("appointment_rescheduled_{$appointment->id}");

                                                // Customer can cancel pending branch or confirmed GCash appointments.
                                                $canCancel =
                                                    ($isPendingBranch || $isConfirmedGcash) && $isBeforeAppointment;
                                            @endphp


                                            {{-- RESCHEDULE --}}
                                            @if ($canReschedule)
                                                <a href="{{ route('user.appointments.reschedule', $appointment->id) }}"
                                                    class="w-full rounded-lg border border-[#849753] px-4 py-2 text-center text-white bg-[#849753] hover:bg-[#6F4E37] text-sm font-medium transition">
                                                    Reschedule
                                                </a>
                                            @endif

                                            {{-- CANCEL --}}
                                            @if ($canCancel)
                                                <div x-data="{
                                                    showCancelModal: false,
                                                    isCancelling: false
                                                }">

                                                    <button type="button" @click="showCancelModal = true"
                                                        class="w-full rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700 text-sm font-medium transition">
                                                        Cancel
                                                    </button>

                                                    {{-- CANCEL CONFIRMATION MODAL --}}
                                                    <div x-cloak x-show="showCancelModal" x-transition.opacity
                                                        @keydown.escape.window="if (!isCancelling) showCancelModal = false"
                                                        @click.self="if (!isCancelling) showCancelModal = false"
                                                        class="fixed inset-0 z-100 flex items-center justify-center bg-black/50 px-4">

                                                        <div
                                                            class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                                                            {{-- LOADING SCREEN --}}
                                                            <div x-cloak x-show="isCancelling" x-transition.opacity
                                                                class="absolute inset-0 z-20 flex flex-col items-center justify-center rounded-2xl bg-white/95 p-6">

                                                                <div
                                                                    class="mb-5 h-14 w-14 animate-spin rounded-full border-4 border-gray-200 border-t-red-600">
                                                                </div>

                                                                <h3 class="text-lg font-bold text-[#6F4E37]">
                                                                    Cancelling Appointment
                                                                </h3>

                                                                <p class="mt-2 text-center text-sm text-gray-500">
                                                                    Please wait while we process your cancellation.
                                                                </p>

                                                                <p class="mt-4 text-xs text-gray-400">
                                                                    Please do not close or refresh this page.
                                                                </p>
                                                            </div>

                                                            {{-- WARNING ICON --}}
                                                            <div
                                                                class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                                                                <svg class="h-8 w-8 text-red-600" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </div>

                                                            {{-- TITLE --}}
                                                            <h3 class="mb-2 text-center text-xl font-bold text-[#6F4E37]">
                                                                Cancel Appointment?
                                                            </h3>

                                                            {{-- DESCRIPTION --}}
                                                            <p
                                                                class="mb-6 text-center text-sm leading-relaxed text-gray-600">
                                                                Are you sure you want to cancel this appointment?
                                                                This action cannot be undone.
                                                            </p>

                                                            {{-- BUTTONS --}}
                                                            <div class="flex gap-3">

                                                                <button type="button" @click="showCancelModal = false"
                                                                    :disabled="isCancelling"
                                                                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition disabled:opacity-50">
                                                                    Keep Appointment
                                                                </button>

                                                                <form
                                                                    action="{{ route('user.my-appointments.cancel', $appointment->id) }}"
                                                                    method="POST" class="flex-1"
                                                                    @submit="isCancelling = true">

                                                                    @csrf
                                                                    @method('PUT')

                                                                    <button type="submit" :disabled="isCancelling"
                                                                        class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition disabled:cursor-not-allowed disabled:opacity-60">

                                                                        <span x-show="!isCancelling">
                                                                            Yes, Cancel
                                                                        </span>

                                                                        <span x-show="isCancelling">
                                                                            Processing...
                                                                        </span>

                                                                    </button>
                                                                </form>

                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>
                                            @endif

                                            {{-- NO ACTION --}}
                                            @if (!$canReschedule && !$canCancel)
                                                <button type="button" disabled
                                                    class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-center text-sm font-medium text-gray-400 opacity-80">
                                                    No Action
                                                </button>
                                            @endif

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="px-5 py-4 border-t border-gray-100 pagination">
                    {{ $appointments->links() }}
                </div>

            @endif

        </div>


        {{-- ================================================================ --}}
        {{-- APPOINTMENT DETAILS MODAL --}}
        {{-- ================================================================ --}}

        <div x-show="showAppointmentModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog" aria-modal="true" aria-labelledby="appointmentModalTitle"
            @click.self="closeAppointmentModal()">

            {{-- DARK OVERLAY --}}
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="closeAppointmentModal()"></div>

            {{-- MODAL POSITION --}}
            <div class="relative min-h-screen flex items-center justify-center p-4">

                {{-- MODAL BOX --}}
                <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl max-h-[90vh] overflow-y-auto"
                    @click.stop>

                    {{-- MODAL HEADER --}}
                    <div class="sticky top-0 bg-white z-10 px-6 py-5 border-b border-gray-100">

                        <div class="flex items-start justify-between">

                            <div>

                                <p class="text-xs font-semibold text-[#849753] uppercase tracking-wide">
                                    Appointment Details
                                </p>

                                <h2 id="appointmentModalTitle" class="text-2xl font-bold text-gray-800 mt-1"
                                    x-text="selectedAppointment ? 'Appointment #' + selectedAppointment.id : 'Appointment #--'">
                                    Appointment #--
                                </h2>

                            </div>

                            <button type="button" @click="closeAppointmentModal()"
                                class="text-gray-400 hover:text-gray-700 text-3xl font-bold leading-none ml-4"
                                aria-label="Close">
                                &times;
                            </button>

                        </div>

                    </div>


                    {{-- MODAL CONTENT --}}
                    <div class="p-6 space-y-6">

                        {{-- APPOINTMENT INFORMATION --}}
                        <div>

                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-3">
                                Appointment Information
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Date
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="selectedAppointment?.date ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>


                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Time
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="
                                        selectedAppointment
                                            ? selectedAppointment.time + ' - ' + selectedAppointment.endTime
                                            : 'N/A'
                                    ">
                                        N/A
                                    </p>

                                </div>


                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Therapist
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="selectedAppointment?.therapist ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>


                                <div class="bg-gray-50 rounded-xl p-4">

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Status
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="selectedAppointment?.status ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- SERVICE INFORMATION --}}
                        <div>

                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-3">
                                Service Information
                            </h3>

                            <div class="bg-gray-50 rounded-xl p-4 space-y-3">

                                <div>

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Service
                                    </p>

                                    <p class="mt-1 font-semibold text-gray-800"
                                        x-text="selectedAppointment?.serviceName ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>


                                <div>

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Description
                                    </p>

                                    <p class="mt-1 text-sm text-gray-600"
                                        x-text="selectedAppointment?.serviceDescription ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>


                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Duration
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800"
                                            x-text="
                                            selectedAppointment
                                                ? selectedAppointment.serviceDuration + ' mins'
                                                : 'N/A'
                                        ">
                                            N/A
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Price
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800"
                                            x-text="
                                            selectedAppointment
                                                ? '₱' + selectedAppointment.servicePrice
                                                : '₱0.00'
                                        ">
                                            ₱0.00
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Level
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800 capitalize"
                                            x-text="selectedAppointment?.level ?? 'N/A'">
                                            N/A
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ADD-ON INFORMATION --}}
                        <div>

                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-3">
                                Add-on Information
                            </h3>

                            <div class="bg-gray-50 rounded-xl p-4">

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Add-on
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800"
                                            x-text="selectedAppointment?.addonName ?? 'None'">
                                            None
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Duration
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800"
                                            x-text="selectedAppointment?.addonDuration ?? 'N/A'">
                                            N/A
                                        </p>

                                    </div>


                                    <div>

                                        <p class="text-xs text-gray-400 uppercase font-semibold">
                                            Price
                                        </p>

                                        <p class="mt-1 font-semibold text-gray-800"
                                            x-text="
                                            selectedAppointment
                                                ? '₱' + selectedAppointment.addonPrice
                                                : '₱0.00'
                                        ">
                                            ₱0.00
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- CUSTOMER CONDITION --}}
                        <div>

                            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide mb-3">
                                Customer Condition
                            </h3>

                            <div class="bg-gray-50 rounded-xl p-4 space-y-4">

                                <div>

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Previous Operations
                                    </p>

                                    <p class="mt-1 text-gray-800 capitalize"
                                        x-text="selectedAppointment?.previousOperations ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>


                                <div>

                                    <p class="text-xs text-gray-400 uppercase font-semibold">
                                        Body Problem
                                    </p>

                                    <p class="mt-1 text-gray-700 whitespace-pre-line"
                                        x-text="selectedAppointment?.bodyProblem ?? 'N/A'">
                                        N/A
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- MODAL FOOTER --}}
                    <div class="sticky bottom-0 bg-white border-t border-gray-100 px-6 py-4 flex justify-end">

                        <button type="button" @click="closeAppointmentModal()"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
                            Close
                        </button>

                    </div>

                </div>

            </div>

        </div>

        {{-- ================================================================ --}}
        {{-- THERAPIST CHANGE REQUEST MODAL --}}
        {{-- ================================================================ --}}

        <div x-cloak x-show="showTherapistChangeModal" x-transition.opacity class="fixed inset-0 z-70 overflow-y-auto"
            role="dialog" aria-modal="true" aria-labelledby="therapistChangeModalTitle"
            @click.self="closeTherapistChangeModal()">
            {{-- OVERLAY --}}
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="closeTherapistChangeModal()"></div>

            <div class="relative min-h-screen flex items-center justify-center p-4">

                <div class="relative w-full max-w-xl rounded-2xl bg-white shadow-2xl max-h-[90vh] overflow-y-auto"
                    @click.stop>

                    {{-- HEADER --}}
                    <div
                        class="sticky top-0 z-10 flex items-start justify-between border-b border-gray-100 bg-white px-6 py-5">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#849753]">
                                Appointment Update
                            </p>

                            <h2 id="therapistChangeModalTitle" class="mt-1 text-xl font-bold text-gray-800">
                                Therapist Change Request
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Appointment #
                                <span x-text="therapistChangeAppointment?.id"></span>
                            </p>
                        </div>

                        <button type="button" @click="closeTherapistChangeModal()" :disabled="confirmingTherapistChange"
                            class="ml-4 text-3xl font-bold leading-none text-gray-400 hover:text-gray-700 disabled:opacity-50"
                            aria-label="Close">
                            &times;
                        </button>

                    </div>

                    {{-- CONTENT --}}
                    <div class="space-y-5 p-6">

                        {{-- LOADING --}}
                        <div x-show="loadingTherapists" class="py-10 text-center">

                            <div
                                class="mx-auto mb-4 h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-t-[#849753]">
                            </div>

                            <p class="text-sm font-medium text-gray-600">
                                Loading available therapists...
                            </p>

                        </div>

                        <div x-show="!loadingTherapists" x-cloak class="space-y-5">

                            {{-- REQUEST INFORMATION --}}
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">

                                <div class="mb-2 flex items-center gap-2">

                                    <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m0 3.75h.008M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.42 0z" />
                                    </svg>

                                    <h3 class="font-bold text-amber-800">
                                        Staff Message
                                    </h3>

                                </div>

                                <p class="text-sm leading-relaxed text-amber-900 whitespace-pre-line"
                                    x-text="therapistChangeReason">
                                </p>

                            </div>

                            {{-- INSTRUCTIONS --}}
                            <div>
                                <h3 class="font-bold text-gray-800">
                                    Choose Your Replacement Therapist
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    Please select one of the available therapists assigned to your appointment week.
                                </p>
                            </div>

                            {{-- ERROR MESSAGE --}}
                            <div x-show="therapistChangeError" x-cloak
                                class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700"
                                x-text="therapistChangeError"></div>

                            {{-- NO AVAILABLE THERAPISTS --}}
                            <div x-show="availableTherapists.length === 0 && !therapistChangeError"
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-8 text-center">
                                <svg class="mx-auto mb-3 h-10 w-10 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17 20h5v-2a3 3 0 00-5.196-2.032M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.196-2.032M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>

                                <p class="font-semibold text-gray-700">
                                    No Available Therapists
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    There are currently no replacement therapists available for your appointment time.
                                </p>

                            </div>

                            {{-- THERAPIST OPTIONS --}}
                            <div x-show="availableTherapists.length > 0" class="space-y-3">

                                <template x-for="therapist in availableTherapists" :key="therapist.id">

                                    <label
                                        class="flex cursor-pointer items-center gap-4 rounded-xl border-2 p-4 transition"
                                        :class="String(selectedTherapistId) === String(therapist.id) ?
                                            'border-[#849753] bg-[#849753]/5' :
                                            'border-gray-200 hover:border-[#849753]'">

                                        {{-- RADIO --}}
                                        <input type="radio" name="replacement_therapist" :value="therapist.id"
                                            x-model="selectedTherapistId"
                                            class="h-4 w-4 border-gray-300 text-[#849753] focus:ring-[#849753]">

                                        {{-- IMAGE --}}
                                        <div
                                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-100">

                                            <template x-if="therapist.image">
                                                <img :src="'/storage/' + therapist.image" :alt="therapist.name"
                                                    class="h-full w-full object-cover">
                                            </template>

                                            <template x-if="!therapist.image">
                                                <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </template>

                                        </div>

                                        {{-- NAME --}}
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-gray-800" x-text="therapist.name"></p>

                                            <p class="mt-0.5 text-xs text-green-700">
                                                Available for your appointment
                                            </p>
                                        </div>

                                        {{-- SELECTED INDICATOR --}}
                                        <span x-show="String(selectedTherapistId) === String(therapist.id)"
                                            class="text-xs font-bold text-[#849753]">
                                            Selected
                                        </span>

                                    </label>

                                </template>

                            </div>

                            {{-- IMPORTANT NOTE --}}
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                                <p class="text-sm leading-relaxed text-gray-600">
                                    <strong class="text-gray-800">Please note:</strong>
                                    Only your therapist will change. Your appointment date, time, service, and payment
                                    details will remain the same.
                                </p>

                            </div>

                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div
                        class="sticky bottom-0 flex flex-col-reverse gap-3 border-t border-gray-100 bg-white px-6 py-4 sm:flex-row sm:justify-end">

                        <button type="button" @click="closeTherapistChangeModal()" :disabled="confirmingTherapistChange"
                            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-50">
                            Close
                        </button>

                        <button type="button" @click="confirmTherapistChange()"
                            :disabled="!selectedTherapistId || loadingTherapists || confirmingTherapistChange"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#849753] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#718343] disabled:cursor-not-allowed disabled:opacity-50">

                            <svg x-show="confirmingTherapistChange" class="h-4 w-4 animate-spin" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>

                            <span x-text="confirmingTherapistChange ? 'Confirming...' : 'Confirm Therapist'"></span>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
