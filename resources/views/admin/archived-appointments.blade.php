@extends('layouts.admin')

@section('title', 'Padayon Massage Center - Archived Appointments')

@php
    use App\Enums\Admin\Appointment\AppointmentStatus;
@endphp

@section('content')

    <div class="min-h-screen flex flex-col">
        <div class="flex-1 p-4 sm:p-6">

            {{-- PAGE HEADER --}}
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
                    Archived Appointments
                </h1>
            </div>

            {{-- STATISTICS --}}
            <div class="mb-8 flex flex-wrap items-center gap-4">

                <div class="flex-1 min-w-35 rounded-xl border-4 border-[#849753] bg-white p-4 shadow-sm sm:p-5">
                    <div class="text-center">
                        <p class="text-xl font-bold text-gray-800 sm:text-2xl">
                            {{ $totalArchivedAppointments }}
                        </p>

                        <p class="mt-0.5 text-xs font-medium text-gray-400">
                            Archived Appointments
                        </p>
                    </div>
                </div>

            </div>

            {{-- FILTERS --}}
            <div class="mb-6 rounded-2xl border-4 border-[#849753] bg-white p-4 shadow-sm sm:p-5">

                <form method="GET" action="{{ route('admin.appointments.archived') }}"
                    class="grid grid-cols-1 gap-4 md:grid-cols-4">

                    {{-- APPOINTMENT DATE --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            Appointment Date
                        </label>

                        <input type="date" name="appointment_date" value="{{ request('appointment_date') }}"
                            onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Status</option>

                            @foreach (AppointmentStatus::cases() as $status)
                                <option value="{{ $status->value }}"
                                    {{ request('status') === $status->value ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- SERVICE --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            Service
                        </label>

                        <select name="service" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Services</option>

                            @foreach ($services as $service)
                                <option value="{{ $service->id }}"
                                    {{ request('service') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- RESET --}}
                    <div class="flex items-end">
                        <a href="{{ route('admin.appointments.archived') }}"
                            class="w-full rounded-lg bg-[#849753] px-6 py-2 text-center text-sm text-white transition hover:bg-[#6F4E37]">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- APPOINTMENT TABLE --}}
            <div class="overflow-hidden rounded-2xl border-4 border-[#849753] bg-white shadow-sm">

                @if ($appointments->isEmpty())

                    <div class="py-16 text-center text-gray-400">

                        <svg class="mx-auto mb-3 h-12 w-12 text-gray-300" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M5 7l1 13h12l1-13M9 7V4h6v3" />

                        </svg>

                        <p class="text-sm">
                            No archived appointments found.
                        </p>

                    </div>
                @else
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>
                                <tr class="bg-gray-50 text-left">

                                    @foreach (['ID', 'Customer', 'Service Details', 'Payment Details', 'Condition', 'Therapist', 'Appointment Time', 'Status', 'Archived Information', 'Action'] as $heading)
                                        <th
                                            class="whitespace-nowrap border-b-2 border-[#849753] px-5 py-3 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                            {{ $heading }}
                                        </th>
                                    @endforeach

                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($appointments as $appointment)
                                    <tr class="align-top transition hover:bg-gray-50">

                                        {{-- ID --}}
                                        <td class="whitespace-nowrap border-b-2 border-[#849753] px-5 py-4 text-gray-600">
                                            {{ $appointment->id }}
                                        </td>

                                        {{-- CUSTOMER --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4">

                                            <p class="whitespace-nowrap font-semibold text-gray-800">
                                                {{ $appointment->walkInCustomer?->name ?? ($appointment->user?->name ?? 'N/A') }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                {{ $appointment->user?->email ?? 'No Email Provided' }}
                                            </p>

                                        </td>

                                        {{-- SERVICE --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4 text-gray-600">

                                            <div class="space-y-1">

                                                <p class="font-semibold text-gray-800">
                                                    {{ $appointment->service?->name ?? 'N/A' }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    {{ $appointment->service?->description ?? 'N/A' }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    {{ $appointment->service?->duration_minutes ?? 'N/A' }}
                                                    Minutes
                                                </p>

                                                <p class="text-xs font-medium capitalize text-gray-500">
                                                    {{ $appointment->level?->value ?? ($appointment->level ?? 'N/A') }}
                                                </p>

                                                <p class="font-semibold text-gray-800">
                                                    {{ $appointment->addOn?->name ?? 'None' }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    {{ $appointment->addOn ? $appointment->addOn->duration_minutes . ' mins' : 'No add-on selected' }}
                                                </p>

                                            </div>

                                        </td>

                                        {{-- Payment Details --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4">

                                            <p class="whitespace-nowrap font-semibold text-gray-800">
                                                {{ match ($appointment->payment_method) {
                                                    'branch' => 'Pay at Counter',
                                                    'gcash' => 'GCash',
                                                    default => 'N/A',
                                                } }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                {{ match ($appointment->payment_type) {
                                                    'full' => 'Full Payment',
                                                    'downpayment' => 'Downpayment',
                                                    default => 'N/A',
                                                } }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                Paid: {{ $appointment->amount_paid ?? 'N/A' }}
                                            </p>

                                        </td>

                                        {{-- CONDITION --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4 text-gray-600">

                                            <div class="space-y-1">

                                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                                    Previous Operations
                                                </p>

                                                <p class="text-sm capitalize text-gray-800">
                                                    {{ $appointment->has_previous_operations ?? 'N/A' }}
                                                </p>

                                                <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                                    Body Problem
                                                </p>

                                                <p class="text-sm text-gray-700">
                                                    {{ \Illuminate\Support\Str::limit($appointment->body_problem ?? 'N/A', 60) }}
                                                </p>

                                            </div>

                                        </td>

                                        {{-- THERAPIST --}}
                                        <td class="whitespace-nowrap border-b-2 border-[#849753] px-5 py-4 text-gray-600">

                                            <p class="font-semibold text-gray-800">
                                                {{ $appointment->therapist?->name ?? 'N/A' }}
                                            </p>

                                        </td>

                                        {{-- APPOINTMENT TIME --}}
                                        <td class="whitespace-nowrap border-b-2 border-[#849753] px-5 py-4 text-gray-600">

                                            <div class="space-y-1">

                                                <p class="text-sm font-semibold text-gray-800">
                                                    {{ $appointment->appointment_date?->format('Y-m-d') ?? 'N/A' }}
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

                                        {{-- STATUS --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4">

                                            @php
                                                $status = $appointment->status;
                                                $statusLabel =
                                                    $status instanceof AppointmentStatus
                                                        ? $status->label()
                                                        : (string) $status;

                                                $statusClasses = match ($status) {
                                                    AppointmentStatus::COMPLETED
                                                        => 'bg-green-50 border-green-200 text-green-700',
                                                    AppointmentStatus::CANCELLED,
                                                    AppointmentStatus::REJECTED,
                                                    AppointmentStatus::NO_SHOW,
                                                    AppointmentStatus::FAILED
                                                        => 'bg-gray-100 border-gray-200 text-gray-600',
                                                    default => 'bg-yellow-50 border-yellow-200 text-yellow-700',
                                                };
                                            @endphp

                                            <span
                                                class="inline-flex whitespace-nowrap rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                                {{ $statusLabel }}
                                            </span>

                                        </td>

                                        {{-- ARCHIVED INFORMATION --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4">

                                            <div class="space-y-1">

                                                <p class="whitespace-nowrap text-sm font-semibold text-gray-800">
                                                    {{ $appointment->archived_at?->timezone('Asia/Manila')->format('M d, Y') ?? 'N/A' }}
                                                </p>

                                                <p class="whitespace-nowrap text-xs text-gray-500">
                                                    {{ $appointment->archived_at?->timezone('Asia/Manila')->format('h:i A') ?? '' }}
                                                </p>

                                            </div>

                                        </td>

                                        {{-- RESTORE ACTION --}}
                                        <td class="border-b-2 border-[#849753] px-5 py-4" onclick="event.stopPropagation()">

                                            <div x-data="{
                                                showConfirm: false,
                                                loading: false,
                                            
                                                submitRestore() {
                                                    if (this.loading) return;
                                            
                                                    this.loading = true;
                                                    this.$refs.restoreForm.submit();
                                                }
                                            }" class="w-full min-w-35">

                                                <button type="button" @click="showConfirm = true"
                                                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#849753] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#6F4E37]">

                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M3 10h4l2-2m-2 2l2 2m-2-2h10a5 5 0 010 10h-2" />
                                                    </svg>

                                                    Restore
                                                </button>

                                                <form x-ref="restoreForm"
                                                    action="{{ route('admin.appointments.restore', $appointment->id) }}"
                                                    method="POST" class="hidden">

                                                    @csrf
                                                    @method('PATCH')

                                                </form>

                                                {{-- RESTORE CONFIRMATION MODAL --}}
                                                <div x-cloak x-show="showConfirm" x-transition.opacity
                                                    class="fixed inset-0 z-120 flex items-center justify-center bg-black/50 p-4">

                                                    <div @click.outside="if (!loading) showConfirm = false"
                                                        x-transition.scale
                                                        class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                                                        <div x-show="!loading">

                                                            <div
                                                                class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#F4EDDB]">

                                                                <svg class="h-7 w-7 text-[#849753]" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">

                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M3 10h4l2-2m-2 2l2 2m-2-2h10a5 5 0 010 10h-2" />

                                                                </svg>

                                                            </div>

                                                            <h3 class="text-center text-lg font-bold text-gray-800">
                                                                Restore Appointment?
                                                            </h3>

                                                            <p class="mt-2 text-center text-sm text-gray-500">
                                                                Are you sure you want to restore appointment
                                                                <span class="font-semibold text-gray-800">
                                                                    #{{ $appointment->id }}
                                                                </span>?
                                                            </p>

                                                            <p class="mt-2 text-center text-xs text-gray-400">
                                                                This appointment will become visible again in the active
                                                                appointment listings.
                                                            </p>

                                                            <div class="mt-6 flex gap-3">

                                                                <button type="button" @click="showConfirm = false"
                                                                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                                                                    Cancel
                                                                </button>

                                                                <button type="button" @click="submitRestore()"
                                                                    class="flex-1 rounded-lg bg-[#849753] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6F4E37]">
                                                                    Restore Appointment
                                                                </button>

                                                            </div>

                                                        </div>

                                                        {{-- LOADING --}}
                                                        <div x-cloak x-show="loading" x-transition.opacity
                                                            class="py-5 text-center">

                                                            <div
                                                                class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-gray-200 border-t-[#849753]">
                                                            </div>

                                                            <h3 class="mt-5 text-base font-bold text-gray-800">
                                                                Restoring Appointment
                                                            </h3>

                                                            <p class="mt-2 text-sm text-gray-500">
                                                                Please wait while we restore this appointment...
                                                            </p>

                                                        </div>

                                                    </div>

                                                </div>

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

        </div>
    </div>

@endsection
