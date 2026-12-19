@extends('layouts.admin')

@section('title', 'Padayon Massage Center - Therapist')

@section('content')

    <div class=" min-h-screen flex flex-col ">

        <div class="flex-1 p-4 sm:p-6">


            {{-- ========================================================= --}}
            {{-- ALPINE ROOT --}}
            {{-- ========================================================= --}}


            <div x-data="{
                showAddModal: false,
                showEditModal: false,
                showFeedbackModal: false,
                showBookingsModal: false,
                bookingsTherapistName: '',
                bookingsList: [],
                bookingsTotal: 0,
                bookingsLoading: false,
                bookingsError: '',
            
                therapistId: null,
            
                name: '',
                email: '',
                description: '',
                specialty: '',
                status: 'available',
                currentImage: null,
            
                feedbackTherapistName: '',
                feedbackList: [],
                feedbackLoading: false,
                feedbackError: '',
            
                openAddModal() {
                    this.showAddModal = true;
            
                    this.name = '';
                    this.email = '';
                    this.description = '';
                    this.specialty = '';
                    this.status = 'available';
                },
            
                openEditModal(therapist) {
                    this.showEditModal = true;
            
                    this.therapistId = therapist.id;
                    this.name = therapist.name ?? '';
                    this.email = therapist.email ?? '';
                    this.description = therapist.description ?? '';
                    this.specialty = therapist.specialty ?? '';
                    this.status = therapist.status ?? 'available';
            
                    this.currentImage = therapist.image ?
                        '{{ asset('storage') }}/' + therapist.image :
                        null;
                },
            
            
                async openFeedbackModal(therapistId, therapistName) {
                    this.showFeedbackModal = true;
                    this.feedbackTherapistName = therapistName;
                    this.feedbackList = [];
                    this.overallFeedback = {
                        average_rating: 0,
                        total_feedback: 0,
                        rating_distribution: {
                            1: 0,
                            2: 0,
                            3: 0,
                            4: 0,
                            5: 0,
                        },
                    };
            
                    this.feedbackError = '';
                    this.feedbackLoading = true;
            
                    try {
                        const url = '{{ route('admin.therapist.feedback', ['therapist' => '__THERAPIST_ID__']) }}'
                            .replace('__THERAPIST_ID__', therapistId);
            
                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
            
                        if (!response.ok) {
                            throw new Error(
                                `Unable to load feedback. Server returned ${response.status}.`
                            );
                        }
            
                        const data = await response.json();
            
                        this.feedbackTherapistName =
                            data.therapist?.name ?? therapistName;
            
                        this.overallFeedback = {
                            average_rating: Number(data.overall?.average_rating ?? 0),
                            total_feedback: Number(data.overall?.total_feedback ?? 0),
                            rating_distribution: {
                                1: Number(data.overall?.rating_distribution?.[1] ?? 0),
                                2: Number(data.overall?.rating_distribution?.[2] ?? 0),
                                3: Number(data.overall?.rating_distribution?.[3] ?? 0),
                                4: Number(data.overall?.rating_distribution?.[4] ?? 0),
                                5: Number(data.overall?.rating_distribution?.[5] ?? 0),
                            },
                        };
            
                        this.feedbackList = Array.isArray(data.feedback) ?
                            data.feedback : [];
            
                    } catch (error) {
                        console.error('Feedback error:', error);
            
                        this.feedbackError =
                            error.message || 'Unable to load feedback. Please try again.';
            
                    } finally {
                        this.feedbackLoading = false;
                    }
                },
            
                showBookingsModal: false,
                bookingsTherapistName: '',
                bookingsList: [],
                bookingsTotal: 0,
                bookingsLoading: false,
                bookingsError: '',
            
                async openBookingsModal(therapistId, therapistName) {
                    this.showBookingsModal = true;
                    this.bookingsTherapistName = therapistName;
                    this.bookingsList = [];
                    this.bookingsTotal = 0;
                    this.bookingsError = '';
                    this.bookingsLoading = true;
            
                    try {
                        const url = '{{ route('admin.therapist.bookings', ['therapist' => '__THERAPIST_ID__']) }}'
                            .replace('__THERAPIST_ID__', therapistId);
            
                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
            
                        if (!response.ok) {
                            throw new Error('Unable to load therapist bookings.');
                        }
            
                        const data = await response.json();
            
                        this.bookingsTherapistName = data.therapist?.name ?? therapistName;
                        this.bookingsList = Array.isArray(data.bookings) ? data.bookings : [];
                        this.bookingsTotal = data.total_bookings ?? this.bookingsList.length;
            
                    } catch (error) {
                        console.error('Bookings error:', error);
                        this.bookingsError = error.message || 'Something went wrong while loading bookings.';
                    } finally {
                        this.bookingsLoading = false;
                    }
                },
            
            
                closeModals() {
                    this.showAddModal = false;
                    this.showEditModal = false;
                    this.showFeedbackModal = false;
                    this.showBookingsModal = false;
            
                },
            
                overallFeedback: {
                    average_rating: 0,
                    total_feedback: 0,
                    rating_distribution: {
                        1: 0,
                        2: 0,
                        3: 0,
                        4: 0,
                        5: 0,
                    },
                }
            }" @keydown.escape.window="closeModals()">



                {{-- NAVIGATION --}}
                <div class="mb-6 flex flex-wrap gap-3">

                    <a href="{{ route('admin.users') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                        Manage Customers
                    </a>

                    <a href="{{ route('admin.therapists') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                        Manage Therapists
                    </a>

                    <a href="{{ route('admin.therapist-weekly-assignments.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                        Manage Therapist Schedule
                    </a>

                </div>
                {{-- ===================================================== --}}
                {{-- PAGE HEADER --}}
                {{-- ===================================================== --}}

                <div class="mb-6">

                    <h1 class="text-2xl font-bold text-gray-800">
                        Manage Therapists
                    </h1>
                </div>


                {{-- ===================================================== --}}
                {{-- SUMMARY CARDS --}}
                {{-- ===================================================== --}}

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">


                    {{-- Total --}}

                    <div
                        class="bg-white rounded-xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 flex items-center justify-center">

                        <div class="text-center">

                            <p class="text-xl sm:text-2xl font-bold text-gray-800">

                                {{ $therapists->total() }}

                            </p>

                            <p class="text-xs text-gray-400 font-medium mt-0.5">

                                Total Therapists

                            </p>

                        </div>

                    </div>


                    {{-- Available --}}

                    <div
                        class="bg-white rounded-xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 flex items-center justify-center">

                        <div class="text-center">

                            <p class="text-xl sm:text-2xl font-bold text-gray-800">

                                {{ $therapists->where('status', 'available')->count() }}

                            </p>

                            <p class="text-xs text-gray-400 font-medium mt-0.5">

                                Available

                            </p>

                        </div>

                    </div>


                    {{-- Unavailable --}}

                    <div
                        class="bg-white rounded-xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 flex items-center justify-center">

                        <div class="text-center">

                            <p class="text-xl sm:text-2xl font-bold text-gray-800">

                                {{ $therapists->where('status', 'unavailable')->count() }}

                            </p>

                            <p class="text-xs text-gray-400 font-medium mt-0.5">

                                Unavailable

                            </p>

                        </div>

                    </div>

                </div>


                {{-- ===================================================== --}}
                {{-- FILTER --}}
                {{-- ===================================================== --}}


                <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 mb-6">

                    <form method="GET" action="{{ route('admin.therapists') }}"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        {{-- Therapist Name --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Therapist Name
                            </label>

                            <select name="name" onchange="this.form.submit()"
                                class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">All Therapists</option>

                                @foreach ($names as $name)
                                    <option value="{{ $name }}" {{ request('name') === $name ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status
                            </label>

                            <select name="status" onchange="this.form.submit()"
                                class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">All Status</option>
                                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>
                                    Available
                                </option>
                                <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>
                                    Unavailable
                                </option>
                            </select>
                        </div>

                        {{-- Specialty --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Specialty
                            </label>

                            <select name="specialty" onchange="this.form.submit()"
                                class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                                <option value="">All Specialties</option>

                                @foreach ($specialties as $specialty)
                                    <option value="{{ $specialty }}"
                                        {{ request('specialty') === $specialty ? 'selected' : '' }}>
                                        {{ $specialty }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Reset --}}
                        <div class="flex items-end">
                            <a href="{{ route('admin.therapists') }}"
                                class="rounded-lg border border-gray-300 px-6 py-2 text-sm text-white hover:bg-[#6F4E37] bg-[#849753] text-center w-full">
                                Reset
                            </a>
                        </div>

                    </form>

                </div>



                {{-- ===================================================== --}}
                {{-- THERAPISTS --}}
                {{-- ===================================================== --}}

                <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm p-4 sm:p-5">


                    {{-- Header --}}

                    <div class="flex items-center justify-between mb-4">

                        <h3 class="font-semibold text-gray-800">
                        </h3>

                        <button type="button" @click="openAddModal()"
                            class="text-xs font-semibold px-4 py-2.5 rounded-lg bg-[#849753] text-white hover:bg-[#6F4E37] transition">

                            + Add New Therapist

                        </button>

                    </div>


                    {{-- ================================================= --}}
                    {{-- EMPTY --}}
                    {{-- ================================================= --}}

                    @if ($therapists->isEmpty())

                        <div class="py-16 text-center text-gray-400">

                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                                stroke-width="1.5" viewBox="0 0 24 24">

                                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                            </svg>

                            <p class="text-sm">
                                No therapists found.
                            </p>

                        </div>
                    @else
                        {{-- ================================================= --}}
                        {{-- CARDS --}}
                        {{-- ================================================= --}}

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">


                            @foreach ($therapists as $therapist)
                                <div
                                    class="rounded-2xl border-4 border-[#849753] bg-white shadow-sm overflow-hidden hover:shadow-md transition">


                                    {{-- Image --}}

                                    <div class="relative h-60 bg-gray-100">

                                        @if ($therapist->image)
                                            <img src="{{ asset('storage/' . $therapist->image) }}"
                                                alt="{{ $therapist->name }}" class="w-full h-full object-fill">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">

                                                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" viewBox="0 0 24 24">

                                                    <path
                                                        d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                                                </svg>

                                            </div>
                                        @endif

                                    </div>


                                    {{-- Card Content --}}

                                    <div class="p-4 sm:p-5">


                                        <div class="flex items-start justify-between gap-3 mb-3">

                                            <div>

                                                <h4 class="font-semibold text-gray-800 text-lg">

                                                    {{ $therapist->name }}

                                                </h4>

                                                <p class="text-sm text-[#849753] font-medium">

                                                    {{ $therapist->specialty }}

                                                </p>

                                            </div>


                                            @if ($therapist->status === 'available')
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-green-50 border border-green-200 text-green-700 text-xs font-semibold rounded-full whitespace-nowrap">

                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500">
                                                    </span>

                                                    Available

                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-gray-100 border border-gray-200 text-gray-500 text-xs font-semibold rounded-full whitespace-nowrap">

                                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400">
                                                    </span>

                                                    Unavailable

                                                </span>
                                            @endif

                                        </div>


                                        {{-- Description --}}

                                        <p class="text-sm text-gray-600 mb-4 line-clamp-3">

                                            {{ $therapist->description ?? 'No description available.' }}

                                        </p>


                                        {{-- Actions --}}
                                        <div class="flex items-center justify-center gap-2">

                                            {{-- Bookings --}}
                                            <button type="button"
                                                @click="openBookingsModal({{ $therapist->id }}, @js($therapist->name))"
                                                class="text-xs font-semibold px-3 py-2 rounded-lg bg-[#849753] text-white hover:bg-[#6F4E37] transition duration-200">
                                                <i class="fas fa-calendar-check mr-1"></i>
                                                Bookings
                                            </button>

                                            {{-- Modify --}}
                                            <button type="button"
                                                @click="openEditModal({{ \Illuminate\Support\Js::from([
                                                    'id' => $therapist->id,
                                                    'name' => $therapist->name,
                                                    'email' => $therapist->email,
                                                    'description' => $therapist->description,
                                                    'specialty' => $therapist->specialty,
                                                    'status' => $therapist->status,
                                                    'image' => $therapist->image,
                                                ]) }})"
                                                class="text-xs font-semibold px-3 py-2 rounded-lg bg-[#849753] text-white hover:bg-[#6F4E37] transition">
                                                Update
                                            </button>

                                            {{-- Feedback --}}
                                            <button type="button"
                                                @click="openFeedbackModal({{ $therapist->id }}, @js($therapist->name))"
                                                class="text-xs font-semibold px-3 py-2 rounded-lg bg-[#849753] text-white hover:bg-[#6F4E37] transition">
                                                Feedback
                                            </button>

                                            {{-- Delete --}}
                                            <form method="POST"
                                                action="{{ route('admin.therapist.destroy', $therapist) }}">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    onclick="return confirm('Delete {{ addslashes($therapist->name) }}? This cannot be undone.')"
                                                    class="text-xs font-semibold px-3 py-2 rounded-lg bg-[#6F4E37] text-white hover:bg-red-600 transition">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>


                        {{-- Pagination --}}

                        @if ($therapists->hasPages())
                            <div class="px-5 py-4 border-t border-gray-100 pagination">

                                {{ $therapists->links() }}

                            </div>
                        @endif

                    @endif

                </div>


                {{-- ===================================================== --}}
                {{-- ADD THERAPIST MODAL --}}
                {{-- ===================================================== --}}

                <div x-show="showAddModal" x-transition.opacity style="display: none;"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4">


                    {{-- Overlay --}}

                    <div class="absolute inset-0 bg-black/50" @click="showAddModal = false">
                    </div>


                    {{-- Modal --}}

                    <div x-show="showAddModal" x-transition
                        class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto"
                        @click.stop>


                        {{-- Header --}}

                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-semibold text-gray-800">

                                    Add New Therapist

                                </h3>

                            </div>

                            <button type="button" @click="showAddModal = false"
                                class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 transition">

                                &times;

                            </button>

                        </div>


                        {{-- Add Form --}}

                        <form method="POST" action="{{ route('admin.therapist.store') }}" enctype="multipart/form-data"
                            class="p-6 space-y-5">

                            @csrf


                            {{-- Name + Email --}}

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Name

                                    </label>

                                    <input type="text" name="name" value="{{ old('name') }}"
                                        placeholder="e.g. Jane Doe" required
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Email

                                    </label>

                                    <input type="email" name="email" value="{{ old('email') }}"
                                        placeholder="e.g. jane@example.com" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>

                            </div>


                            {{-- Password --}}


                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-data="{ showPassword: false, showConfirmPassword: false }">

                                {{-- Password --}}
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-700">
                                        Password
                                    </label>

                                    <div class="relative">
                                        <input :type="showPassword ? 'text' : 'password'" name="password"
                                            placeholder="Min 8 characters" required
                                            class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                        <button type="button" @click="showPassword = !showPassword"
                                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-[#6F4E37]"
                                            :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                            {{-- Eye icon --}}
                                            <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            {{-- Eye-off icon --}}
                                            <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3l18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.09A10.7 10.7 0 0 1 12 4.88c6.25 0 9.75 7.12 9.75 7.12a15.8 15.8 0 0 1-3.14 3.98M6.61 6.61C3.8 8.37 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.2 0 2.3-.22 3.3-.6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Confirm Password --}}
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-700">
                                        Confirm Password
                                    </label>

                                    <div class="relative">
                                        <input :type="showConfirmPassword ? 'text' : 'password'"
                                            name="password_confirmation" placeholder="Re-enter password" required
                                            class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-[#6F4E37]"
                                            :aria-label="showConfirmPassword ? 'Hide confirm password' : 'Show confirm password'">
                                            {{-- Eye icon --}}
                                            <svg x-show="!showConfirmPassword" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            {{-- Eye-off icon --}}
                                            <svg x-show="showConfirmPassword" x-cloak xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3l18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.09A10.7 10.7 0 0 1 12 4.88c6.25 0 9.75 7.12 9.75 7.12a15.8 15.8 0 0 1-3.14 3.98M6.61 6.61C3.8 8.37 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.2 0 2.3-.22 3.3-.6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>



                            {{-- Specialty + Status --}}

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Specialty

                                    </label>

                                    <input type="text" name="specialty" value="{{ old('specialty') }}"
                                        placeholder="e.g. Couples Therapy" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Status

                                    </label>

                                    <select name="status" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm">

                                        <option value="available">
                                            Available
                                        </option>

                                        <option value="unavailable">
                                            Unavailable
                                        </option>

                                    </select>

                                </div>

                            </div>


                            {{-- Description --}}

                            <div>

                                <label class="mb-2 block text-sm font-medium text-gray-700">

                                    Description

                                </label>

                                <textarea name="description" rows="4" placeholder="Short therapist description"
                                    class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">{{ old('description') }}</textarea>

                            </div>


                            {{-- Image --}}

                            <div>

                                <label class="mb-2 block text-sm font-medium text-gray-700">

                                    Profile Image

                                </label>

                                <input type="file" name="image" accept="image/*"
                                    class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm">

                                <p class="mt-1 text-xs text-gray-500">

                                    JPG, JPEG, PNG. Max 2MB.

                                </p>

                            </div>


                            {{-- Buttons --}}

                            <div class="flex items-center justify-end gap-3 pt-2">

                                <button type="button" @click="showAddModal = false"
                                    class="rounded-xl bg-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition">

                                    Cancel

                                </button>

                                <button type="submit"
                                    class="rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white hover:bg-[#6F4E37] transition">

                                    Save Therapist

                                </button>

                            </div>

                        </form>

                    </div>

                </div>



                {{-- ====================================================== --}}
                {{-- THERAPIST BOOKINGS MODAL --}}
                {{-- ====================================================== --}}

                <div x-cloak x-show="showBookingsModal" x-transition.opacity
                    @keydown.escape.window="showBookingsModal = false"
                    class="fixed inset-0 z-100 flex items-center justify-center p-3 sm:p-5" style="display: none;">
                    {{-- BACKDROP --}}
                    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showBookingsModal = false"></div>

                    {{-- MODAL --}}
                    <div x-show="showBookingsModal" x-transition
                        class="relative w-full max-w-6xl max-h-[90vh] flex flex-col
               overflow-hidden rounded-2xl bg-white shadow-2xl">

                        {{-- HEADER --}}
                        <div
                            class="flex items-center justify-between gap-4
                    px-5 py-4 sm:px-6 border-b border-gray-100">

                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-gray-800">
                                    Therapist Bookings
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    <span class="font-semibold text-[#849753]" x-text="bookingsTherapistName">
                                    </span>
                                </p>
                            </div>

                            <button type="button" @click="showBookingsModal = false"
                                class="flex items-center justify-center w-9 h-9
                       rounded-full text-gray-500 hover:bg-gray-100
                       hover:text-gray-800 transition">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        {{-- TOTAL BOOKINGS --}}
                        <div class="px-5 py-3 sm:px-6 bg-[#F8F6F2] border-b border-gray-100">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-calendar-alt text-[#849753]"></i>

                                <span>
                                    Total bookings:
                                    <strong class="text-gray-800" x-text="bookingsTotal">
                                    </strong>
                                </span>
                            </div>
                        </div>

                        {{-- MODAL BODY --}}
                        <div class="flex-1 overflow-y-auto p-5 sm:p-6">

                            {{-- LOADING --}}
                            <div x-show="bookingsLoading" class="flex flex-col items-center justify-center py-16">
                                <div
                                    class="w-10 h-10 border-4 border-gray-200
                            border-t-[#849753] rounded-full animate-spin">
                                </div>

                                <p class="mt-4 text-sm text-gray-500">
                                    Loading therapist bookings...
                                </p>
                            </div>

                            {{-- ERROR --}}
                            <div x-show="!bookingsLoading && bookingsError"
                                class="rounded-xl border border-red-200 bg-red-50
                       p-5 text-center">
                                <i class="fas fa-exclamation-circle text-2xl text-red-500"></i>

                                <p class="mt-2 text-sm font-medium text-red-700" x-text="bookingsError">
                                </p>

                                <button type="button" @click="showBookingsModal = false"
                                    class="mt-4 rounded-lg bg-red-600 px-4 py-2
                           text-sm font-semibold text-white hover:bg-red-700">
                                    Close
                                </button>
                            </div>

                            {{-- EMPTY STATE --}}
                            <div x-show="!bookingsLoading && !bookingsError && bookingsList.length === 0"
                                class="flex flex-col items-center justify-center py-16 text-center">


                                <h3 class="mt-4 text-base font-bold text-gray-800">
                                    No Bookings Found
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    This therapist does not have any assigned appointments yet.
                                </p>
                            </div>

                            {{-- BOOKINGS TABLE --}}
                            <div x-show="!bookingsLoading && !bookingsError && bookingsList.length > 0"
                                class="overflow-x-auto rounded-xl border border-gray-200">
                                <table class="w-full min-w-212.5 text-left">

                                    <thead class="bg-[#F8F6F2]">
                                        <tr class="text-xs uppercase tracking-wider text-gray-500">
                                            <th class="px-4 py-4 font-semibold">Customer</th>
                                            <th class="px-4 py-4 font-semibold">Service</th>
                                            <th class="px-4 py-4 font-semibold">Date</th>
                                            <th class="px-4 py-4 font-semibold">Time</th>
                                            <th class="px-4 py-4 font-semibold">Price</th>
                                            <th class="px-4 py-4 font-semibold">Status</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-100">

                                        <template x-for="booking in bookingsList" :key="booking.id">
                                            <tr class="hover:bg-gray-50 transition">

                                                {{-- CUSTOMER --}}
                                                <td class="px-4 py-4">
                                                    <div class="flex items-center gap-2">
                                                        <div>
                                                            <p class="text-sm font-semibold text-gray-800"
                                                                x-text="booking.customer_name">
                                                            </p>

                                                            <p class="text-xs text-gray-400">
                                                                Booking #<span x-text="booking.id"></span>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>

                                                {{-- SERVICE --}}
                                                <td class="px-4 py-4 text-sm font-medium text-gray-700"
                                                    x-text="booking.service">
                                                </td>

                                                {{-- DATE --}}
                                                <td class="px-4 py-4 text-sm text-gray-600 whitespace-nowrap"
                                                    x-text="booking.date">
                                                </td>

                                                {{-- TIME --}}
                                                <td class="px-4 py-4 text-sm text-gray-600 whitespace-nowrap"
                                                    x-text="booking.time">
                                                </td>

                                                {{-- PRICE --}}
                                                <td class="px-4 py-4 text-sm font-semibold text-gray-800 whitespace-nowrap"
                                                    x-text="booking.price">
                                                </td>

                                                {{-- STATUS --}}
                                                <td class="px-4 py-4">
                                                    <span
                                                        class="inline-flex items-center rounded-full px-3 py-1
                                   text-xs font-semibold whitespace-nowrap"
                                                        :class="booking.status_color" x-text="booking.status">
                                                    </span>
                                                </td>

                                            </tr>
                                        </template>

                                    </tbody>
                                </table>
                            </div>

                        </div>

                        {{-- FOOTER --}}
                        <div
                            class="flex justify-end border-t border-gray-100
                    bg-gray-50 px-5 py-4 sm:px-6">

                            <button type="button" @click="showBookingsModal = false"
                                class="rounded-lg bg-[#849753] px-6 py-2.5
                       text-sm font-semibold text-white
                       hover:bg-[#6F4E37] transition">
                                Close
                            </button>

                        </div>

                    </div>
                </div>


                {{-- ===================================================== --}}
                {{-- MODIFY THERAPIST MODAL --}}
                {{-- ===================================================== --}}

                <div x-show="showEditModal" x-transition.opacity style="display: none;"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4">


                    {{-- Overlay --}}

                    <div class="absolute inset-0 bg-black/50" @click="showEditModal = false">
                    </div>


                    {{-- Modal --}}

                    <div x-show="showEditModal" x-transition
                        class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl max-h-[90vh] overflow-y-auto"
                        @click.stop>


                        {{-- Header --}}

                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">

                            <div>

                                <h3 class="text-lg font-semibold text-gray-800">

                                    Modify Therapist

                                </h3>



                            </div>

                            <button type="button" @click="showEditModal = false"
                                class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 transition">

                                &times;

                            </button>

                        </div>


                        {{-- Edit Form --}}

                        <form :action="'{{ url('/admin/therapists') }}/' + therapistId" method="POST"
                            enctype="multipart/form-data" class="p-6 space-y-5">

                            @csrf

                            @method('PUT')


                            {{-- Current Image --}}

                            <div class="flex justify-center">

                                <div class="text-center">

                                    <p class="text-sm font-medium text-gray-700 mb-3">

                                        Current Profile Picture

                                    </p>


                                    <template x-if="currentImage">

                                        <img :src="currentImage" alt="Therapist"
                                            class="w-32 h-32 rounded-2xl object-cover border border-gray-200 shadow-sm mx-auto">

                                    </template>


                                    <template x-if="!currentImage">

                                        <div
                                            class="w-32 h-32 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto">

                                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor"
                                                stroke-width="1.5" viewBox="0 0 24 24">

                                                <path
                                                    d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                                            </svg>

                                        </div>

                                    </template>

                                </div>

                            </div>


                            {{-- Name + Email --}}

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Name

                                    </label>

                                    <input type="text" name="name" x-model="name" required
                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Email

                                    </label>

                                    <input type="email" name="email" x-model="email" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>

                            </div>


                            {{-- Password --}}


                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-data="{ showNewPassword: false, showConfirmPassword: false }">

                                {{-- New Password --}}
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-700">
                                        New Password (optional)
                                    </label>

                                    <div class="relative">
                                        <input :type="showNewPassword ? 'text' : 'password'" name="password"
                                            placeholder="Leave empty to keep current" autocomplete="new-password"
                                            class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                        <button type="button" @click="showNewPassword = !showNewPassword"
                                            :aria-label="showNewPassword ? 'Hide password' : 'Show password'"
                                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-[#6F4E37]">
                                            <svg x-show="!showNewPassword" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            <svg x-show="showNewPassword" x-cloak xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3l18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.09A10.7 10.7 0 0 1 12 4.88c6.25 0 9.75 7.12 9.75 7.12a15.8 15.8 0 0 1-3.14 3.98M6.61 6.61C3.8 8.37 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.2 0 2.3-.22 3.3-.6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Confirm New Password --}}
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-gray-700">
                                        Confirm New Password
                                    </label>

                                    <div class="relative">
                                        <input :type="showConfirmPassword ? 'text' : 'password'"
                                            name="password_confirmation" placeholder="Leave empty to keep current"
                                            autocomplete="new-password"
                                            class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 pr-12 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                        <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                            :aria-label="showConfirmPassword ? 'Hide confirm password' : 'Show confirm password'"
                                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-[#6F4E37]">
                                            <svg x-show="!showConfirmPassword" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            <svg x-show="showConfirmPassword" x-cloak xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3l18 18M10.58 10.59a2 2 0 0 0 2.83 2.83M9.88 5.09A10.7 10.7 0 0 1 12 4.88c6.25 0 9.75 7.12 9.75 7.12a15.8 15.8 0 0 1-3.14 3.98M6.61 6.61C3.8 8.37 2.25 12 2.25 12s3.5 7.12 9.75 7.12c1.2 0 2.3-.22 3.3-.6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>



                            {{-- Specialty + Status --}}

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Specialty

                                    </label>

                                    <input type="text" name="specialty" x-model="specialty" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20">

                                </div>


                                <div>

                                    <label class="mb-2 block text-sm font-medium text-gray-700">

                                        Status

                                    </label>

                                    <select name="status" x-model="status" required
                                        class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm">

                                        <option value="available">
                                            Available
                                        </option>

                                        <option value="unavailable">
                                            Unavailable
                                        </option>

                                    </select>

                                </div>

                            </div>


                            {{-- Description --}}

                            <div>

                                <label class="mb-2 block text-sm font-medium text-gray-700">

                                    Description

                                </label>

                                <textarea name="description" x-model="description" rows="4"
                                    class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm outline-none focus:ring-4 focus:ring-[#849753]/20"></textarea>

                            </div>


                            {{-- Change Image --}}

                            <div>

                                <label class="mb-2 block text-sm font-medium text-gray-700">

                                    Change Profile Image

                                </label>

                                <input type="file" name="image" accept="image/*"
                                    class="w-full rounded-xl border border-[#849753] bg-white px-4 py-3 text-sm">

                                <p class="mt-1 text-xs text-gray-500">

                                    Leave empty to keep the current picture.

                                </p>

                            </div>


                            {{-- Buttons --}}

                            <div class="flex items-center justify-end gap-3 pt-2">

                                <button type="button" @click="showEditModal = false"
                                    class="rounded-xl bg-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition">

                                    Cancel

                                </button>

                                <button type="submit"
                                    class="rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white hover:bg-[#6F4E37] transition">

                                    Update Therapist

                                </button>

                            </div>

                        </form>

                    </div>

                </div>


                {{-- ===================================================== --}}
                {{-- THERAPIST FEEDBACK MODAL --}}
                {{-- ===================================================== --}}

                <div x-show="showFeedbackModal" x-transition.opacity style="display: none;"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4">

                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-black/50" @click="showFeedbackModal = false">
                    </div>

                    {{-- Modal --}}
                    <div x-show="showFeedbackModal" x-transition
                        class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl max-h-[90vh] flex flex-col"
                        @click.stop>

                        {{-- Header --}}
                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between shrink-0">

                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    Therapist Feedback
                                </h3>

                                <p class="text-sm text-[#849753] font-medium mt-1" x-text="feedbackTherapistName">
                                </p>

                                <p class="text-xs text-gray-400 mt-0.5">
                                    Ratings and comments from clients
                                </p>
                            </div>

                            <button type="button" @click="showFeedbackModal = false"
                                class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-gray-200 transition">

                                &times;

                            </button>
                        </div>

                        {{-- Loading --}}
                        <div x-show="feedbackLoading" class="flex-1 flex items-center justify-center py-16">

                            <div class="text-center">

                                <svg class="w-8 h-8 mx-auto animate-spin text-[#849753]" fill="none"
                                    viewBox="0 0 24 24">

                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4">
                                    </circle>

                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>

                                </svg>

                                <p class="text-sm text-gray-500 mt-3">
                                    Loading feedback...
                                </p>

                            </div>
                        </div>


                        {{-- OVERALL FEEDBACK SUMMARY --}}
                        <div x-show="!feedbackLoading && !feedbackError"
                            class="px-6 py-5 bg-[#F8F6F2] border-b border-gray-100">

                            <div class="grid grid-cols-2 gap-4 mb-5">

                                {{-- Average Rating --}}
                                <div class="bg-white rounded-xl border border-gray-200 p-4">

                                    <p class="text-xs text-gray-500 font-medium">
                                        Overall Rating
                                    </p>

                                    <div class="flex items-center gap-2 mt-2">

                                        <span class="text-3xl font-bold text-gray-800"
                                            x-text="Number(overallFeedback.average_rating).toFixed(1)">
                                        </span>

                                        <div>
                                            <div class="flex text-yellow-400 text-sm">
                                                <template x-for="star in 5" :key="star">
                                                    <span
                                                        :class="star <= Math.round(overallFeedback.average_rating) ?
                                                            'text-yellow-400' :
                                                            'text-gray-300'">
                                                        ★
                                                    </span>
                                                </template>
                                            </div>

                                            <p class="text-xs text-gray-400">
                                                out of 5
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                {{-- Total Feedback --}}
                                <div class="bg-white rounded-xl border border-gray-200 p-4">

                                    <p class="text-xs text-gray-500 font-medium">
                                        Total Feedback
                                    </p>

                                    <p class="text-3xl font-bold text-gray-800 mt-2"
                                        x-text="overallFeedback.total_feedback">
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        Client reviews
                                    </p>

                                </div>

                            </div>

                            {{-- Rating Distribution --}}
                            <div class="bg-white rounded-xl border border-gray-200 p-4">

                                <h4 class="text-sm font-semibold text-gray-700 mb-4">
                                    Rating Distribution
                                </h4>

                                <template x-for="star in [5, 4, 3, 2, 1]" :key="star">

                                    <div class="flex items-center gap-3 mb-2">

                                        <span class="text-xs font-medium text-gray-600 w-8" x-text="star + ' ★'">
                                        </span>

                                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">

                                            <div class="h-full bg-[#849753] rounded-full transition-all duration-300"
                                                :style="{
                                                    width: (overallFeedback.total_feedback > 0 ?
                                                        (overallFeedback.rating_distribution[star] /
                                                            overallFeedback.total_feedback) * 100 :
                                                        0) + '%'
                                                }">
                                            </div>

                                        </div>

                                        <span class="text-xs text-gray-500 w-7 text-right"
                                            x-text="overallFeedback.rating_distribution[star]">
                                        </span>

                                    </div>

                                </template>

                            </div>

                        </div>


                        {{-- Error --}}
                        <div x-show="!feedbackLoading && feedbackError" class="p-6">

                            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600"
                                x-text="feedbackError">
                            </div>

                        </div>

                        {{-- Feedback List --}}
                        <div x-show="!feedbackLoading && !feedbackError" class="flex-1 overflow-y-auto p-6">

                            {{-- No Feedback --}}
                            <template x-if="feedbackList.length === 0">

                                <div class="py-12 text-center">

                                    <svg class="w-12 h-12 mx-auto text-gray-300" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m-3 5a9 9 0 100-18 9 9 0 000 18z" />

                                    </svg>

                                    <p class="text-sm font-medium text-gray-500 mt-3">
                                        No feedback yet.
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        This therapist has not received any client feedback.
                                    </p>

                                </div>

                            </template>

                            {{-- Feedback Items --}}
                            <div x-show="feedbackList.length > 0" class="space-y-4">

                                <template x-for="feedback in feedbackList" :key="feedback.id">

                                    <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">

                                        {{-- User + Date --}}
                                        <div class="flex items-start justify-between gap-4">

                                            <div class="flex items-center gap-3">

                                                {{-- Avatar --}}
                                                <div
                                                    class="w-10 h-10 rounded-full bg-[#849753]/10 text-[#849753] flex items-center justify-center font-semibold text-sm shrink-0">

                                                    <span x-text="(feedback.user_name || 'A').charAt(0).toUpperCase()">
                                                    </span>

                                                </div>

                                                <div>

                                                    <p class="text-sm font-semibold text-gray-800"
                                                        x-text="feedback.user_name">
                                                    </p>

                                                    <p class="text-xs text-gray-400" x-text="feedback.created_at">
                                                    </p>

                                                </div>

                                            </div>

                                            {{-- Rating --}}
                                            <div class="flex items-center gap-0.5 shrink-0">

                                                <template x-for="star in 5" :key="star">

                                                    <svg class="w-4 h-4"
                                                        :class="star <= feedback.rating ?
                                                            'text-yellow-400' :
                                                            'text-gray-300'"
                                                        fill="currentColor" viewBox="0 0 20 20">

                                                        <path
                                                            d="M9.049 2.927c.3-.921
                                                                                                                                                                                                                                                                                                                                                                                            1.603-.921 1.902 0l1.07
                                                                                                                                                                                                                                                                                                                                                                                            3.292a1 1 0 00.95.69h3.462
                                                                                                                                                                                                                                                                                                                                                                                            c.969 0 1.371 1.24.588
                                                                                                                                                                                                                                                                                                                                                                                            1.81l-2.8 2.034a1 1 0
                                                                                                                                                                                                                                                                                                                                                                                            00-.364 1.118l1.07 3.292
                                                                                                                                                                                                                                                                                                                                                                                            c.3.921-.755 1.688-1.538
                                                                                                                                                                                                                                                                                                                                                                                            1.118l-2.8-2.034a1 1
                                                                                                                                                                                                                                                                                                                                                                                            0 00-1.176 0l-2.8 2.034
                                                                                                                                                                                                                                                                                                                                                                                            c-.783.57-1.838-.197-1.538
                                                                                                                                                                                                                                                                                                                                                                                            -1.118l1.07-3.292a1 1
                                                                                                                                                                                                                                                                                                                                                                                            0 00-.364-1.118L2.98
                                                                                                                                                                                                                                                                                                                                                                                            8.72c-.783-.57-.38-1.81.588
                                                                                                                                                                                                                                                                                                                                                                                            -1.81H7.03a1 1 0 00.95-.69
                                                                                                                                                                                                                                                                                                                                                                                            l1.07-3.292z" />

                                                    </svg>

                                                </template>

                                                <span class="ml-1 text-xs font-semibold text-gray-600"
                                                    x-text="feedback.rating + '/5'">
                                                </span>

                                            </div>

                                        </div>

                                        {{-- Comment --}}
                                        <div class="mt-4 pl-13">

                                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"
                                                x-text="feedback.comment || 'No comment provided.'">
                                            </p>

                                        </div>

                                    </div>

                                </template>

                            </div>

                        </div>

                        {{-- Footer --}}
                        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between shrink-0">

                            <p class="text-xs text-gray-400" x-show="!feedbackLoading">

                                <span x-text="feedbackList.length"></span>
                                feedback(s)

                            </p>

                            <button type="button" @click="showFeedbackModal = false"
                                class="rounded-xl bg-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition">

                                Close

                            </button>

                        </div>

                    </div>

                </div>



            </div>

        </div>

    </div>

@endsection
