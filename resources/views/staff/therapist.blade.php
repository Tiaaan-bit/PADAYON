@extends('layouts.staff')

@section('title', 'Padayon Massage Center - Therapists')

@section('content')

    <div class="min-h-screen flex flex-col">

        <div class="flex-1 p-4 sm:p-6">

            {{-- ========================================================= --}}
            {{-- PAGE HEADER --}}
            {{-- ========================================================= --}}

            <div class="mb-6">

                <h1 class="text-2xl font-bold text-gray-800">
                    Manage Therapists
                </h1>

            </div>

            {{-- ========================================================= --}}
            {{-- FILTERS --}}
            {{-- ========================================================= --}}

            <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm p-4 sm:p-5 mb-6">

                <form method="GET" action="{{ route('staff.therapists') }}"
                    class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                    {{-- Availability Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Availability Date
                        </label>

                        <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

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

                    {{-- Daily Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Availability Status
                        </label>

                        <select name="status" onchange="this.form.submit()"
                            class="w-full rounded-lg border-2 border-[#849753] focus:border-indigo-500 focus:ring-indigo-500">

                            <option value="">All Status</option>

                            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>
                                Inactive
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

                        <a href="{{ route('staff.therapists') }}"
                            class="rounded-lg border border-gray-300 px-6 py-2 text-sm bg-[#849753] hover:bg-[#6F4E37] text-white text-center w-full transition">

                            Reset Filters

                        </a>

                    </div>

                </form>

            </div>
            {{-- ========================================================= --}}
            {{-- THERAPISTS --}}
            {{-- ========================================================= --}}

            <div class="bg-white rounded-2xl border-4 border-[#849753] shadow-sm p-4 sm:p-5">

                @if ($therapists->isEmpty())

                    <div class="py-16 text-center text-gray-400">

                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">

                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                        </svg>

                        <p class="text-sm">
                            No therapists found.
                        </p>

                        <p class="text-xs mt-1">
                            Try changing your filters or selected date.
                        </p>

                    </div>
                @else
                    {{-- ================================================= --}}
                    {{-- THERAPIST CARDS --}}
                    {{-- ================================================= --}}

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                        @foreach ($therapists as $therapist)
                            @php
                                $dailyStatus = $therapist->dailyAvailabilities->first()?->status ?? 'available';

                                $isAvailable = $dailyStatus === 'available';
                            @endphp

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

                                    {{-- Availability Badge --}}
                                    <div class="absolute top-3 right-3">

                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold shadow-sm
                                        {{ $isAvailable ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">

                                            <span
                                                class="w-1.5 h-1.5 rounded-full
                                            {{ $isAvailable ? 'bg-green-500' : 'bg-gray-400' }}">
                                            </span>

                                            {{ $isAvailable ? 'Active' : 'Inactive' }}

                                        </span>

                                    </div>

                                </div>

                                {{-- Card Content --}}
                                <div class="p-4 sm:p-5">

                                    <div class="flex items-start justify-between gap-3 mb-3">

                                        <div class="min-w-0">

                                            <h4 class="font-semibold text-gray-800 text-lg">
                                                {{ $therapist->name }}
                                            </h4>

                                            <p class="text-sm text-[#849753] font-medium">
                                                {{ $therapist->specialty ?? 'No specialty assigned' }}
                                            </p>

                                        </div>

                                        {{-- Daily Availability Toggle --}}
                                        <div class="flex flex-col items-end gap-2 shrink-0">

                                            <span
                                                class="text-xs font-semibold
                                            {{ $isAvailable ? 'text-green-600' : 'text-gray-500' }}">

                                                {{ ucfirst($dailyStatus) }}

                                            </span>

                                            <form action="{{ route('staff.therapist.update', $therapist->id) }}"
                                                method="POST" onsubmit="this.querySelector('button').disabled = true;">

                                                @csrf
                                                @method('PUT')

                                                {{-- Selected Date --}}
                                                <input type="hidden" name="date" value="{{ $selectedDate }}">

                                                {{-- New Availability --}}
                                                <input type="hidden" name="status"
                                                    value="{{ $isAvailable ? 'unavailable' : 'available' }}">

                                                {{-- Preserve Filters --}}
                                                <input type="hidden" name="name" value="{{ request('name') }}">

                                                <input type="hidden" name="filter_status" value="{{ request('status') }}">

                                                <input type="hidden" name="specialty" value="{{ request('specialty') }}">

                                                <input type="hidden" name="page" value="{{ request('page', 1) }}">

                                                <button type="submit"
                                                    aria-label="Toggle {{ $therapist->name }} availability"
                                                    title="Change availability for {{ $selectedDate }}"
                                                    class="relative inline-flex h-7 w-12 items-center rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#849753]
                                                    {{ $isAvailable ? 'bg-green-500' : 'bg-gray-300' }}">

                                                    <span
                                                        class="inline-block h-5 w-5 transform rounded-full bg-white shadow-md transition-transform duration-300
                                                    {{ $isAvailable ? 'translate-x-6' : 'translate-x-1' }}">
                                                    </span>

                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                    {{-- Description --}}
                                    <p class="text-sm text-gray-600 line-clamp-3">

                                        {{ $therapist->description ?? 'No description available.' }}

                                    </p>

                                </div>

                            </div>
                        @endforeach

                    </div>

                    {{-- ================================================= --}}
                    {{-- PAGINATION --}}
                    {{-- ================================================= --}}

                    @if ($therapists->hasPages())
                        <div class="px-2 sm:px-5 py-4 mt-5 border-t border-gray-100 pagination">

                            {{ $therapists->links() }}

                        </div>
                    @endif

                @endif

            </div>

        </div>

    </div>

@endsection
