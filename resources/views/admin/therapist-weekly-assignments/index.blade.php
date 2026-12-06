@extends('layouts.admin')

@section('title', 'Therapist Weekly Assignments')

@section('content')
    <div class="p-4 sm:p-6">

        {{-- NAVIGATION --}}
        <div class="mb-6 flex flex-wrap gap-3">

            <a href="{{ route('admin.users') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                Manage Customers
            </a>

            <a href="{{ route('admin.users.archived') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#718343]">
                Archived Customers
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

        {{-- PAGE TITLE --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Therapist Weekly Assignments
            </h1>
        </div>

        {{-- AUTOMATIC MONTH/YEAR FILTER --}}
        {{-- AUTOMATIC MONTH/YEAR FILTER --}}
        <form id="scheduleFilterForm" method="GET" action="{{ route('admin.therapist-weekly-assignments.index') }}"
            class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                {{-- MONTH --}}
                <div>
                    <label for="month" class="mb-2 block text-sm font-semibold text-gray-700">
                        Month
                    </label>

                    <select id="month" name="month" onchange="this.form.submit()"
                        class="w-full rounded-xl border-2 border-[#849753] focus:border-[#849753] focus:ring-[#849753]">

                        @foreach (range(1, 12) as $monthNumber)
                            <option value="{{ $monthNumber }}" @selected($month === $monthNumber)>
                                {{ \Carbon\Carbon::create()->month($monthNumber)->format('F') }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- YEAR --}}
                <div>
                    <label for="year" class="mb-2 block text-sm font-semibold text-gray-700">
                        Year
                    </label>

                    <input type="number" id="year" name="year" value="{{ $year }}" min="2020"
                        max="2100" onchange="this.form.submit()"
                        onkeydown="if(event.key === 'Enter') { event.preventDefault(); this.form.submit(); }"
                        class="w-full rounded-xl border-2 border-[#849753] focus:border-[#849753] focus:ring-[#849753]">
                </div>

                {{-- SAVE ASSIGNMENTS --}}
                <div class="flex items-end">
                    <button type="button" onclick="document.getElementById('assignmentForm').requestSubmit()"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#849753] px-6 py-2.5 font-semibold text-white shadow-sm transition hover:bg-[#718443]">

                        <i class="fas fa-save"></i>
                        Save Assignments
                    </button>
                </div>

            </div>
        </form>

        {{-- ASSIGNMENT FORM --}}
        {{-- ASSIGNMENT FORM --}}
        <form id="assignmentForm" method="POST" action="{{ route('admin.therapist-weekly-assignments.update') }}">
            @csrf
            @method('PUT')

            <input type="hidden" name="year" value="{{ $year }}">
            <input type="hidden" name="month" value="{{ $month }}">

            {{-- SCHEDULE HEADER --}}
            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                        {{ $year }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        Select the therapists who will be available during each week.
                    </p>
                </div>

            </div>

            {{-- WEEKLY ASSIGNMENTS --}}
            <div class="space-y-6">

                @foreach ($weeks as $weekNumber => $week)
                    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                        {{-- WEEK HEADER --}}
                        <div class="border-b border-gray-100 bg-[#F4EDDB] p-5">

                            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">
                                        Week {{ $weekNumber }}
                                    </h3>

                                    <p class="text-sm text-gray-600">
                                        {{ \Carbon\Carbon::create($year, $month, $week['start'])->format('F j') }}
                                        –
                                        {{ \Carbon\Carbon::create($year, $month, $week['end'])->format('F j, Y') }}
                                    </p>
                                </div>

                                <span class="text-sm font-semibold text-[#6F4E37]">
                                    {{ count($week['therapist_ids']) }}
                                    assigned
                                </span>

                            </div>

                        </div>

                        {{-- THERAPIST LIST --}}
                        <div class="grid grid-cols-1 gap-3 p-5 sm:grid-cols-2 lg:grid-cols-3">

                            @forelse ($therapists as $therapist)
                                <label
                                    class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:border-[#849753] hover:bg-[#849753]/5">

                                    <input type="checkbox" name="assignments[{{ $weekNumber }}][]"
                                        value="{{ $therapist->id }}" @checked(in_array((string) $therapist->id, $week['therapist_ids'], true))
                                        class="rounded border-gray-300 text-[#849753] focus:ring-[#849753]">

                                    @if ($therapist->image)
                                        <img src="{{ asset('storage/' . $therapist->image) }}"
                                            alt="{{ $therapist->name }}" class="h-12 w-12 rounded-full object-cover">
                                    @else
                                        <div
                                            class="flex h-12 w-12 items-center justify-center rounded-full bg-[#849753]/10 font-bold text-[#849753]">
                                            {{ strtoupper(substr($therapist->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">

                                        <p class="truncate text-sm font-semibold text-gray-800">
                                            {{ $therapist->name }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ $therapist->status }}
                                        </p>

                                    </div>

                                </label>

                            @empty

                                <p class="col-span-full py-5 text-center text-sm text-gray-500">
                                    No therapists found.
                                </p>
                            @endforelse

                        </div>

                    </section>
                @endforeach

            </div>

        </form>

    </div>
@endsection
