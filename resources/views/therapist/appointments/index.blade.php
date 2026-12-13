<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png"
        href="{{ !empty($websiteSettings?->logo_path)
            ? asset('storage/' . $websiteSettings->logo_path)
            : asset('build/assets/images/logo.png') }}">
    <title>My Appointments | Padayon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#D6BB9E] px-4 py-6 font-sans text-[#38352F] sm:px-6 sm:py-8">
    @php
        $statusOptions = [
            'pending' => 'Pending',
            'confirm' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'rejected' => 'Rejected',
            'no show' => 'No Show',
            'failed' => 'Failed',
        ];
    @endphp

    <main class="mx-auto w-full max-w-7xl">
        <header class="mb-7 flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <h1 class="mb-1.5 text-2xl font-bold text-black sm:text-[28px]">My Appointments</h1>
            </div>
            <a href="{{ route('therapist.ai.index') }}"
                class="inline-flex items-center gap-2 rounded-lg  bg-[#849753] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#6F4E37]">
                Back to AI Assistant
            </a>
        </header>

        <section class="mb-6 grid grid-cols-2 gap-3.5 lg:grid-cols-4 lg:gap-4">
            <div class="rounded-xl border-4 border-[#849753] bg-white p-4 sm:p-5 text-center">
                <p class="mb-3 text-xs font-medium text-[#817B72] sm:text-sm">Today's Appointments</p>
                <p class="text-2xl font-bold text-[#6F4E37] sm:text-[28px]">{{ $todayCount }}</p>
            </div>
            <div class="rounded-xl border-4 border-[#849753] bg-white p-4 sm:p-5 text-center">
                <p class="mb-3 text-xs font-medium text-[#817B72] sm:text-sm">Upcoming Appointments</p>
                <p class="text-2xl font-bold text-[#6F4E37] sm:text-[28px]">{{ $upcomingCount }}</p>
            </div>
            <div class="rounded-xl border-4 border-[#849753] bg-white p-4 sm:p-5 text-center">
                <p class="mb-3 text-xs font-medium text-[#817B72] sm:text-sm">Completed Appointments</p>
                <p class="text-2xl font-bold text-[#6F4E37] sm:text-[28px]">{{ $completedCount }}</p>
            </div>
            <div class="rounded-xl border-4 border-[#849753] bg-white p-4 sm:p-5 text-center">
                <p class="mb-3 text-xs font-medium text-[#817B72] sm:text-sm">Total Appointments</p>
                <p class="text-2xl font-bold text-[#6F4E37] sm:text-[28px]">{{ $totalCount }}</p>
            </div>
        </section>

        <form method="GET" action="{{ route('therapist.appointments.index') }}"
            class="mb-5 flex flex-col flex-wrap gap-3 rounded-xl border-4 border-[#849753] bg-white p-4 sm:flex-row sm:items-center sm:p-5">
            <input type="search" name="search" value="{{ request('search') }}"
                placeholder="Search customer or service..." aria-label="Search customer or service"
                class="min-h-11 w-full min-w-0 flex-1 rounded-lg border-2 border-[#849753] bg-white px-3 text-sm text-[#38352F] outline-none transition placeholder:text-[#A39B91] focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/15 sm:min-w-50">
            <select name="status" aria-label="Filter by status"
                class="min-h-11 w-full rounded-lg border-2 border-[#849753] bg-white px-3 text-sm text-[#38352F] outline-none focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/15 sm:w-auto sm:min-w-38.75">
                <option value="">All Statuses</option>
                @foreach ($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" aria-label="Filter by appointment date"
                class="min-h-11 w-full rounded-lg border-2 border-[#849753] bg-white px-3 text-sm text-[#38352F] outline-none transition focus:border-[#849753] focus:ring-2 focus:ring-[#849753]/15 sm:w-auto sm:min-w-45">
            <button type="submit"
                class="min-h-11 rounded-lg bg-[#849753] px-5 text-sm font-semibold text-white transition hover:bg-[#6F4E37] focus:outline-none focus:ring-2 focus:ring-[#849753]/30">Apply
                Filters</button>
            @if (request()->hasAny(['search', 'status', 'date']))
                <a href="{{ route('therapist.appointments.index') }}"
                    class="self-center text-sm font-medium text-[#6F4E37] underline-offset-4 hover:underline">Clear
                    Filters</a>
            @endif
        </form>


        <div class="overflow-hidden rounded-xl border-2 border-[#849753] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-262.5 border-collapse text-left">
                    <thead class="bg-[#849753] text-white">
                        <tr>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Customer</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Service</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Appointment Date</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Appointment Time</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Payment</th>
                            <th class="px-5 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                            <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E9E3D9]">
                        @forelse ($appointments as $appointment)
                            @php
                                $customerName =
                                    $appointment->user?->name ??
                                    ($appointment->walkInCustomer?->name ?? 'Unknown Customer');

                                $bookingType = $appointment->user ? 'Online Booking' : 'Walk-in Booking';

                                $statusValue =
                                    $appointment->status instanceof \BackedEnum
                                        ? $appointment->status->value
                                        : $appointment->status;

                                $statusClass = match ($statusValue) {
                                    'confirm' => 'bg-[#E8F1E2] text-[#52733E]',
                                    'completed' => 'bg-[#E4EFEA] text-[#39745B]',
                                    'pending' => 'bg-[#FFF2D9] text-[#98702B]',
                                    'cancelled', 'rejected', 'failed' => 'bg-[#FBE8E6] text-[#A34D46]',
                                    'no show' => 'bg-[#EEE9F4] text-[#71578B]',
                                    default => 'bg-neutral-100 text-neutral-600',
                                };

                                $statusLabel = match ($statusValue) {
                                    'confirm' => 'Confirmed',
                                    'no show' => 'No Show',
                                    default => ucfirst($statusValue ?? 'Unknown'),
                                };

                                $appointmentDate = $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y')
                                    : 'N/A';

                                $appointmentTime = $appointment->appointment_time
                                    ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                    : 'N/A';

                                $appointmentEndTime = $appointment->appointment_end_time
                                    ? \Carbon\Carbon::parse($appointment->appointment_end_time)->format('h:i A')
                                    : 'N/A';

                                $serviceName = $appointment->service?->name ?? 'N/A';
                                $serviceDescription = $appointment->service?->description ?? 'N/A';

                                $addonName = $appointment->addOn?->name ?? 'None';
                            @endphp

                            <tr class="transition hover:bg-[#F8F6F2]">
                                {{-- Customer --}}
                                <td class="px-5 py-4 border-b-2 border-[#849753]">
                                    <p class="text-sm font-bold text-[#6F4E37]">
                                        {{ $customerName }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#817B72]">
                                        {{ $bookingType }}
                                    </p>
                                </td>

                                {{-- Service --}}
                                <td class="px-5 py-4 border-b-2 border-[#849753]">
                                    <p class="text-sm font-semibold text-[#38352F]">
                                        {{ $serviceName }}
                                    </p>
                                    <p class="text-sm font-semibold text-[#38352F]">
                                        {{ $serviceDescription }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#817B72]">
                                        Add-on: {{ $addonName }}
                                    </p>
                                </td>

                                {{-- Date --}}
                                <td class="px-5 py-4 text-sm text-[#38352F] border-b-2 border-[#849753]">
                                    {{ $appointmentDate }}
                                </td>

                                {{-- Time --}}
                                <td class="px-5 py-4 text-sm text-[#38352F] border-b-2 border-[#849753]">
                                    {{ $appointmentTime }} - {{ $appointmentEndTime }}
                                </td>

                                {{-- Payment --}}
                                <td class="px-5 py-4 border-b-2 border-[#849753]">
                                    <p class="text-sm font-medium text-[#38352F]">
                                        {{ $appointment->payment_method === 'branch'
                                            ? 'Pay at Counter'
                                            : ucfirst($appointment->payment_method ?? 'N/A') }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#817B72]">
                                        {{ ucfirst($appointment->payment_status ?? 'N/A') }}
                                    </p>
                                </td>

                                {{-- Status --}}
                                <td class="px-5 py-4 border-b-2 border-[#849753]">
                                    <span
                                        class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-bold {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                {{-- Action --}}
                                <td class="px-5 py-4 text-center border-b-2 border-[#849753]">
                                    <button type="button"
                                        class="view-details-button inline-flex items-center justify-center gap-2 rounded-lg border border-[#849753] px-3.5 py-2 text-xs font-bold text-[#849753] transition hover:bg-[#6F4E37] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#849753]/30"
                                        data-customer="{{ $customerName }}" data-booking-type="{{ $bookingType }}"
                                        data-service="{{ $serviceName }}" data-addon="{{ $addonName }}"
                                        data-date="{{ $appointmentDate }}" data-time="{{ $appointmentTime }}"
                                        data-end-time="{{ $appointmentEndTime }}"
                                        data-level="{{ ucfirst($appointment->level ?? 'N/A') }}"
                                        data-body-problem="{{ $appointment->body_problem ?? 'Not provided' }}"
                                        data-operations="{{ ucfirst($appointment->has_previous_operations ?? 'N/A') }}"
                                        data-payment-method="{{ $appointment->payment_method === 'branch'
                                            ? 'Pay at Counter'
                                            : ucfirst($appointment->payment_method ?? 'N/A') }}"
                                        data-payment-status="{{ ucfirst($appointment->payment_status ?? 'N/A') }}"
                                        data-amount="{{ number_format((float) ($appointment->payment_amount ?? 0), 2) }}"
                                        data-status="{{ $statusLabel }}">
                                        View Details
                                        <span aria-hidden="true">→</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#F4EDDB]">
                                            <svg class="h-7 w-7 text-[#849753]" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-base font-bold text-[#6F4E37]">
                                            No Appointments Found
                                        </h3>

                                        <p class="mt-1 text-sm text-[#817B72]">
                                            There are no appointments matching your current search or filter.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        {{-- ====================================================== --}}
        {{-- PAGINATION --}}
        {{-- ====================================================== --}}

        @if ($appointments->hasPages())
            <div class="px-5 py-4 border-t border-gray-100 pagination">

                {{ $appointments->links() }}

            </div>
        @endif
    </main>

    {{-- Appointment Details Modal --}}
    <div class="appointment-modal fixed inset-0 z-9999 hidden items-center justify-center bg-black/60 p-2.5 sm:p-5"
        id="appointmentModal" aria-hidden="true">
        <div class="modal-content max-h-[90vh] w-full max-w-180 overflow-y-auto rounded-2xl bg-white shadow-2xl scrollbar-none [&::-webkit-scrollbar]:hidden"
            role="dialog" aria-modal="true" aria-labelledby="appointmentModalTitle">
            <div class="flex items-center justify-between gap-4 border-b-2 border-[#849753] px-5 py-5 sm:px-6">
                <h2 id="appointmentModalTitle" class="text-lg font-bold text-[#6F4E37]">Appointment Details</h2>
                <button type="button" id="closeAppointmentModal" aria-label="Close appointment details"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-[#F3F0EB] text-2xl leading-none text-[#6F4E37] transition hover:bg-[#E9E3D9]">&times;</button>
            </div>

            <div class="px-5 py-6 sm:px-6">
                <div class="mb-6 rounded-xl bg-[#F4EDDB] p-4 border-2 border-[#849753]">
                    <span class="mb-1.5 block text-[11px] text-[#817B72]">Customer Name</span>
                    <strong id="modalCustomer" class="text-lg font-bold text-[#6F4E37]">N/A</strong>
                </div>

                <section class="mb-6">
                    <h3 class="mb-3.5 text-sm font-bold text-[#6F4E37]">Appointment Information</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Booking Type</span><strong
                                id="modalBookingType"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Appointment Status</span><strong
                                id="modalStatus"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Appointment Date</span><strong
                                id="modalDate"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Start Time</span><strong
                                id="modalTime"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">End Time</span><strong
                                id="modalEndTime"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                    </div>
                </section>

                <section class="mb-6">
                    <h3 class="mb-3.5 text-sm font-bold text-[#6F4E37]">Massage Information</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Service</span><strong
                                id="modalService"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Add-on</span><strong id="modalAddon"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">None</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Massage Level</span><strong
                                id="modalLevel"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                    </div>
                </section>

                <section class="mb-6">
                    <h3 class="mb-3.5 text-sm font-bold text-[#6F4E37]">Customer Information &amp; Safety Reminder</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2"><span class="mb-1 block text-[11px] text-[#817B72]">Reported Body
                                Concerns</span><strong id="modalBodyProblem"
                                class="block whitespace-pre-wrap wrap-break-word text-sm font-semibold leading-relaxed">Not
                                provided</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Previous Operations</span><strong
                                id="modalOperations"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                    </div>
                </section>

                <section class="mb-1">
                    <h3 class="mb-3.5 text-sm font-bold text-[#6F4E37]">Payment Information</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Payment Method</span><strong
                                id="modalPaymentMethod"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Payment Status</span><strong
                                id="modalPaymentStatus"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">N/A</strong></div>
                        <div><span class="mb-1 block text-[11px] text-[#817B72]">Payment Amount</span><strong
                                id="modalAmount"
                                class="block wrap-break-word text-sm font-semibold leading-relaxed">0.00</strong></div>
                    </div>
                </section>
            </div>

            <div class="flex justify-end border-t border-[#E9E3D9] px-5 py-4 sm:px-6">
                <button type="button" id="modalDone"
                    class="rounded-lg bg-[#849753] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#718343] focus:outline-none focus:ring-2 focus:ring-[#849753]/30">Done</button>
            </div>
        </div>
    </div>

    <style>
        /* Only controls the modal's visibility; all visual styling uses Tailwind utilities. */
        .appointment-modal.show {
            display: flex;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('appointmentModal');
            const closeButton = document.getElementById('closeAppointmentModal');
            const doneButton = document.getElementById('modalDone');
            let previousFocus = null;

            const fields = {
                customer: 'modalCustomer',
                bookingType: 'modalBookingType',
                date: 'modalDate',
                time: 'modalTime',
                endTime: 'modalEndTime',
                status: 'modalStatus',
                service: 'modalService',
                addon: 'modalAddon',
                level: 'modalLevel',
                operations: 'modalOperations',
                bodyProblem: 'modalBodyProblem',
                paymentMethod: 'modalPaymentMethod',
                paymentStatus: 'modalPaymentStatus',
                amount: 'modalAmount',
            };

            function openModal(button) {
                previousFocus = button;
                Object.entries(fields).forEach(([key, elementId]) => {
                    const element = document.getElementById(elementId);
                    if (element) element.textContent = button.dataset[key] || 'N/A';
                });
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                closeButton.focus();
            }

            function closeModal() {
                modal.classList.remove('show');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (previousFocus) previousFocus.focus();
            }

            document.querySelectorAll('.view-details-button').forEach(button => {
                button.addEventListener('click', () => openModal(button));
            });
            closeButton.addEventListener('click', closeModal);
            doneButton.addEventListener('click', closeModal);
            modal.addEventListener('click', event => {
                if (event.target === modal) closeModal();
            });
            document.addEventListener('keydown', event => {
                if (modal.classList.contains('show') && event.key === 'Escape') closeModal();
            });
        });
    </script>
</body>

</html>
