@extends('layouts.user')

@section('title', 'Padayon Massage Center - Dashboard')

@section('content')



    <div class="px-4 sm:px-6 lg:px-8 py-5" x-data="dashboardCalendar(@js($calendarEvents))">

        @include('components.aira-floating')

        {{-- =========================================================
        MAIN DASHBOARD
    ========================================================== --}}

        <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_420px] 2xl:grid-cols-[minmax(0,1fr)_460px] gap-6">



            {{-- =====================================================
            LEFT SIDE
        ====================================================== --}}

            <section class="min-w-0">



                {{-- =================================================
                WELCOME IMAGE
            ================================================== --}}


                <div x-data="{
                    images: @js(
    $imagePosts
        ->map(
            fn($imagePost) => [
                'url' => asset('storage/' . $imagePost->image_path),
                'alt' => 'Update from Padayon Massage Center',
            ],
        )
        ->values(),
),
                    currentIndex: 0,
                    timer: null,
                
                    startSlider() {
                        if (this.images.length > 1) {
                            this.timer = setInterval(() => {
                                this.currentIndex = (this.currentIndex + 1) % this.images.length;
                            }, 5000);
                        }
                    },
                
                    stopSlider() {
                        if (this.timer) {
                            clearInterval(this.timer);
                            this.timer = null;
                        }
                    },
                
                    next() {
                        this.currentIndex = (this.currentIndex + 1) % this.images.length;
                    },
                
                    previous() {
                        this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                    }
                }" x-init="startSlider()" @mouseenter="stopSlider()" @mouseleave="startSlider()"
                    @keydown.left.prevent="previous()" @keydown.right.prevent="next()" tabindex="0"
                    aria-label="Padayon image announcements slider"
                    class="relative w-full h-70 sm:h-87.5 md:h-105 lg:h-120
           xl:h-[calc(100vh-260px)] min-h-87.5 max-h-162.5
           overflow-hidden rounded-2xl  border-4 border-[#849753] bg-white shadow-sm">

                    {{-- Posted Images --}}
                    <template x-if="images.length > 0">
                        <div class="absolute inset-0">

                            <template x-for="(image, index) in images" :key="image.url">

                                <img x-show="currentIndex === index" x-transition.opacity.duration.500ms
                                    :src="image.url" :alt="image.alt" :loading="index === 0 ? 'eager' : 'lazy'"
                                    class="absolute inset-0 w-full h-full object-fill">

                            </template>

                            {{-- Slide Indicators --}}
                            <div x-show="images.length > 1"
                                class="absolute bottom-4 left-0 right-0 z-10 flex justify-center gap-2">
                                <template x-for="(image, index) in images" :key="image.url">

                                    <button type="button" @click.stop="currentIndex = index"
                                        :aria-label="'Show image ' + (index + 1)"
                                        :aria-current="currentIndex === index ? 'true' : 'false'"
                                        :class="currentIndex === index ?
                                            'w-6 bg-white' :
                                            'w-2 bg-white/60 hover:bg-white'"
                                        class="h-2 rounded-full transition-all"></button>

                                </template>
                            </div>

                        </div>
                    </template>

                    {{-- Fallback Image --}}
                    <template x-if="images.length === 0">

                        <img src="{{ asset('images/Welcome.webp') }}" alt="Welcome to Padayon Massage Center"
                            loading="eager" class="absolute inset-0 w-full h-full object-cover">

                    </template>

                </div>




                {{-- =================================================
                THERAPISTS SECTION
            ================================================== --}}

                <section class="mt-5 rounded-2xl bg-white  border-4 border-[#849753] shadow-sm overflow-hidden">

                    {{-- Section Header --}}

                    @php
                        $today = now('Asia/Manila');
                        $weekNumber = (int) ceil($today->day / 7);
                    @endphp

                    <div class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            <div>
                                <h2 class="text-base font-bold border-b-2 border-[#849753] text-gray-800">
                                    Duty For
                                    {{ $today->copy()->startOfMonth()->addDays(($weekNumber - 1) * 7)->format('F j') }}
                                    –
                                    {{ $today->copy()->startOfMonth()->addDays(min($weekNumber * 6, $today->daysInMonth))->format('F j, Y') }}
                                </h2>
                            </div>
                        </div>
                    </div>


                    {{-- Therapist Cards --}}

                    <div class="px-4 pb-4">

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">

                            @forelse($therapists as $therapist)
                                <div
                                    class="rounded-xl border-2 border-[#849753] bg-white shadow-sm
                                    overflow-hidden hover:shadow-md transition">

                                    {{-- Therapist Image --}}

                                    <div class="relative h-60 bg-gray-100">

                                        @if ($therapist->image)
                                            <img src="{{ asset('storage/' . $therapist->image) }}"
                                                alt="{{ $therapist->name }}" loading="lazy" decoding="async"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">

                                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor"
                                                    stroke-width="1.5" viewBox="0 0 24 24">

                                                    <path
                                                        d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />

                                                </svg>

                                            </div>
                                        @endif

                                    </div>


                                    {{-- Therapist Information --}}

                                    <div class="p-3">
                                        <h3 class="text-base font-bold text-gray-800 truncate">
                                            {{ $therapist->name }}
                                        </h3>

                                        <p class="text-xs text-[#849753] font-semibold truncate mt-1">
                                            {{ $therapist->specialty }}
                                        </p>
                                    </div>

                                </div>

                            @empty

                                <div class="col-span-full text-center py-6">

                                    <p class="text-xs text-gray-500">
                                        No therapists assigned for Week {{ $weekNumber }} of the month.
                                    </p>

                                </div>
                            @endforelse

                        </div>

                    </div>

                </section>

            </section>



            {{-- =====================================================
            RIGHT SIDEBAR
        ====================================================== --}}

            <aside class="space-y-4">

                {{-- ========================================================= --}}
                {{-- CALENDAR --}}
                {{-- ========================================================= --}}
                <section x-data="dashboardCalendar(@js($calendarEvents))"
                    class="rounded-2xl bg-white  border-4 border-[#849753] shadow-sm overflow-visible">
                    {{-- Calendar Header --}}
                    <div class="px-4 py-3">

                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-gray-800 truncate border-b-2 border-[#849753]">
                                Calendar
                            </h2>
                        </div>

                        {{-- Month Navigation --}}
                        <div class="flex items-center justify-between mt-2">

                            {{-- Previous Month --}}
                            <button type="button" @click="previousMonth()"
                                class="w-7 h-7 rounded-md text-gray-400
                   hover:text-gray-700 hover:bg-gray-100
                   transition"
                                aria-label="Previous month">
                                ‹
                            </button>

                            {{-- Current Month --}}
                            <p class="text-sm font-bold text-gray-700" x-text="monthName"></p>

                            {{-- Next Month --}}
                            <button type="button" @click="nextMonth()"
                                class="w-7 h-7 rounded-md text-gray-400
                   hover:text-gray-700 hover:bg-gray-100
                   transition"
                                aria-label="Next month">
                                ›
                            </button>

                        </div>
                    </div>


                    {{-- Calendar --}}
                    <div class="px-3 pb-2">

                        {{-- Weekdays --}}
                        <div class="grid grid-cols-7 mb-1">

                            <template x-for="day in weekdays" :key="day">
                                <div class="text-center text-sm font-bold
                       text-gray-700 uppercase"
                                    x-text="day.charAt(0)"></div>
                            </template>

                        </div>


                        {{-- Calendar Dates --}}
                        <div class="grid grid-cols-7 border-t border-l border-gray-100">

                            <template x-for="(day, index) in calendarDays" :key="index">

                                <div class="calendar-day relative border-r border-b border-l border-t border-[#849753] p-1"
                                    :class="{
                                        'bg-gray-50': !day.currentMonth,
                                        'bg-[#F4EDDB]': day.isToday,
                                        'cursor-pointer': day.events.length > 0
                                    }">

                                    {{-- Date Number --}}
                                    <div class="flex justify-center relative z-10">

                                        <span
                                            class="inline-flex items-center justify-center
                               w-5 h-5 rounded-full text-sm font-bold"
                                            :class="{
                                                'text-gray-400': !day.currentMonth,
                                                'text-gray-700': day.currentMonth && !day.isToday,
                                                'bg-[#849753] text-white font-bold': day.isToday
                                            }"
                                            x-text="day.number"></span>

                                    </div>



                                    {{-- Appointment Status Indicators --}}
                                    <div x-show="day.events.length > 0"
                                        class="flex flex-wrap justify-center items-center gap-0.5 mt-1 relative z-10">
                                        <template x-for="event in day.events"
                                            :key="event.id ?? event.date + event.time + event.title">
                                            <span class="w-1.5 h-1.5 rounded-full"
                                                :class="statusIndicatorClass(event.status)"
                                                :title="statusLabel(event.status)"></span>
                                        </template>
                                    </div>


                                    {{-- Hover Highlight --}}
                                    <div x-show="day.events.length > 0"
                                        class="calendar-highlight absolute inset-0
                           rounded-md border-2 border-[#849753]
                           bg-[#849753]/10">
                                    </div>


                                    {{-- Appointment Hover Popup --}}
                                    <div x-show="day.events.length > 0"
                                        class="calendar-popup absolute z-100
                           right-full top-0 mr-2
                           w-64 max-w-62.5
                           bg-white border border-gray-200
                           rounded-xl shadow-xl p-3">

                                        {{-- Popup Header --}}
                                        <div
                                            class="flex items-center justify-between
                               gap-2 mb-2 pb-2
                               border-b border-gray-100">

                                            <div>

                                                <p class="text-sm font-semibold text-gray-900"
                                                    x-text="formatDate(day.date)"></p>

                                                <p class="text-sm text-gray-800 mt-0.5"
                                                    x-text="
                                    day.events.length +
                                    ' appointment' +
                                    (day.events.length > 1 ? 's' : '')
                                ">
                                                </p>

                                            </div>

                                            <span
                                                class="shrink-0 inline-flex items-center
                                   justify-center min-w-5 h-5 px-1
                                   rounded-full
                                   bg-[#849753]/10 text-[#526333]
                                   text-sm font-semibold"
                                                x-text="day.events.length"></span>

                                        </div>


                                        {{-- Appointments --}}
                                        <div
                                            class="space-y-2 max-h-64
                               overflow-y-auto scrollbar-thin">

                                            <template x-for="event in day.events"
                                                :key="event.id ??
                                                    event.date + event.time + event.end_time + event.title + event
                                                    .description">

                                                <div
                                                    class="rounded-lg bg-gray-50
                                       border border-gray-100
                                       px-2.5 py-2">

                                                    {{-- Time + Status --}}
                                                    <div
                                                        class="flex items-center
                                           justify-between gap-2">

                                                        <p class="text-sm font-semibold text-gray-800"
                                                            x-text="event.time + ' - ' + event.end_time"></p>


                                                        {{-- Appointment Status --}}
                                                        <span
                                                            class="shrink-0 text-xs px-2 py-0.5 rounded-full font-semibold"
                                                            :class="statusBadgeClass(event.status)"
                                                            x-text="statusLabel(event.status)"></span>


                                                    </div>


                                                    {{-- Service --}}
                                                    <p class="text-sm font-semibold text-gray-800 mt-1 truncate"
                                                        x-text="event.title + ' - ' + event.description">

                                                    </p>

                                                    {{-- Therapist --}}
                                                    <p class="text-sm text-gray-800
                                           truncate"
                                                        x-text="
                                        'Therapist: ' +
                                        event.therapist
                                    ">
                                                    </p>

                                                </div>

                                            </template>

                                        </div>

                                    </div>

                                </div>

                            </template>

                        </div>

                    </div>

                </section>




                {{-- =================================================
     ANNOUNCEMENTS
================================================== --}}

                <section x-data="{ showAllAnnouncements: false }" class="rounded-2xl bg-white  border-4 border-[#849753] shadow-sm">
                    <div class="px-4 py-4">

                        {{-- Header --}}
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-gray-800 truncate border-b-2 border-[#849753]">
                                Announcements
                            </h2>
                        </div>

                        {{-- Announcements --}}
                        <div class="mt-4 space-y-1">

                            @forelse($posts as $index => $post)
                                <article x-show="showAllAnnouncements || {{ $index }} < 3" x-transition
                                    class="py-2 rounded-lg bg-gray-50 border-b-2 border-[#849753] px-3">
                                    <h3 class="text-base font-bold text-gray-800 truncate">
                                        {{ $post->title }}
                                    </h3>

                                    @if ($post->content)
                                        <p class="text-base font-bold text-gray-800 truncate">
                                            {{ $post->content }}
                                        </p>
                                    @endif
                                </article>

                            @empty

                                <p class="text-xs text-gray-500">
                                    None
                                </p>
                            @endforelse

                        </div>

                        {{-- Show More / Show Less Arrow --}}
                        @if ($posts->count() > 3)
                            <div class="flex justify-center mt-2">

                                <button type="button" @click="showAllAnnouncements = !showAllAnnouncements"
                                    class="flex items-center justify-center
                           w-8 h-8 rounded-full
                           text-gray-400
                           hover:text-[#6F4E37]
                           hover:bg-gray-100
                           transition"
                                    :aria-label="showAllAnnouncements
                                        ?
                                        'Show fewer announcements' :
                                        'Show all announcements'">

                                    <svg class="w-4 h-4 transition-transform duration-200"
                                        :class="{ 'rotate-180': showAllAnnouncements }" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>

                                </button>

                            </div>
                        @endif

                    </div>
                </section>



                {{-- =================================================
     TODAY'S APPOINTMENTS
================================================== --}}

                <section x-data="{ showAllToday: false }" class="rounded-2xl bg-white  border-4 border-[#849753] shadow-sm">
                    <div class="px-4 py-4">

                        {{-- Header --}}
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-bold text-gray-800 truncate border-b-2 border-[#849753]">
                                    Today's Appointment
                                </h2>
                            </div>
                        </div>

                        {{-- Appointments --}}
                        <div class="mt-3 space-y-1">

                            @forelse($todayAppointments as $index => $appointment)
                                <div x-show="showAllToday || {{ $index }} < 3" x-transition
                                    class="rounded-lg bg-gray-50 border-b-2 border-[#849753] px-3 py-3">
                                    <div class="flex items-start justify-between gap-2">

                                        {{-- Appointment Information --}}
                                        <div class="min-w-0">

                                            {{-- Service --}}
                                            <p class="text-sm font-bold text-gray-800 truncate">
                                                {{ $appointment->service->name ?? 'Service' }} -
                                                {{ $appointment->service->description ?? 'Description' }}
                                            </p>

                                            {{-- Therapist --}}
                                            @if ($appointment->therapist)
                                                <p class="text-sm font-bold text-gray-800 truncate">
                                                    Therapist:
                                                    {{ $appointment->therapist->name }}
                                                </p>
                                            @endif

                                            {{-- Time --}}
                                            <p class="text-sm font-bold text-gray-800 truncate">
                                                {{ $appointment->start_datetime->format('h:i A') }}

                                                @if ($appointment->end_datetime)
                                                    -
                                                    {{ $appointment->end_datetime->format('h:i A') }}
                                                @endif
                                            </p>

                                        </div>

                                        {{-- Status --}}
                                        @if ($appointment->status === \App\Enums\Admin\Appointment\AppointmentStatus::CONFIRMED)
                                            <span
                                                class="shrink-0 rounded-full
                                       bg-green-100 px-2 py-1
                                       text-[9px] font-medium
                                       text-green-700">
                                                Confirmed
                                            </span>
                                        @elseif ($appointment->status === \App\Enums\Admin\Appointment\AppointmentStatus::PENDING)
                                            <span
                                                class="shrink-0 rounded-full
                                       bg-yellow-100 px-2 py-1
                                       text-[9px] font-medium
                                       text-yellow-700">
                                                Pending
                                            </span>
                                        @endif

                                    </div>

                                </div>

                            @empty

                                <div
                                    class="rounded-lg bg-gray-50
                           border border-gray-100 px-3 py-3">
                                    <p class="text-[10px] text-gray-500">
                                        No appointments scheduled for today.
                                    </p>
                                </div>
                            @endforelse

                        </div>

                        {{-- Show More / Show Less Arrow --}}
                        @if ($todayAppointments->count() > 3)
                            <div class="flex justify-center mt-3">

                                <button type="button" @click="showAllToday = !showAllToday"
                                    class="flex items-center justify-center
                           w-8 h-8 rounded-full
                           text-gray-400
                           hover:text-[#6F4E37]
                           hover:bg-gray-100
                           transition"
                                    :aria-label="showAllToday
                                        ?
                                        'Show fewer appointments' :
                                        'Show all appointments'">

                                    <svg class="w-4 h-4 transition-transform duration-200"
                                        :class="{ 'rotate-180': showAllToday }" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>

                                </button>

                            </div>
                        @endif

                    </div>
                </section>






                {{-- =================================================
     UPCOMING APPOINTMENTS
================================================== --}}

                <section x-data="{ showAll: false }" class="rounded-2xl bg-white  border-4 border-[#849753] shadow-sm">
                    <div class="px-4 py-4">

                        {{-- Header --}}
                        <div class="flex items-center justify-between   ">
                            <div>
                                <h2 class="text-base font-bold text-gray-800 truncate border-b-2 border-[#849753]">
                                    Upcoming Appointment
                                </h2>
                            </div>
                        </div>

                        {{-- Appointments --}}
                        <div class="mt-3 space-y-1">

                            @forelse($upcomingAppointments as $index => $appointment)
                                <div x-show="showAll || {{ $index }} < 3" x-transition
                                    class="rounded-lg bg-gray-50 border-b-2 border-[#849753] px-3 py-3">
                                    <div class="flex items-start justify-between gap-2">

                                        {{-- Appointment Information --}}
                                        <div class="min-w-0">

                                            {{-- Service Name --}}
                                            <p class="text-sm font-bold text-gray-800 truncate">
                                                {{ $appointment->service->name ?? 'Service' }} -
                                                {{ $appointment->service->description ?? 'Description' }}
                                            </p>

                                            {{-- Therapist --}}
                                            @if ($appointment->therapist)
                                                <p class="text-sm font-bold text-gray-800 truncate">
                                                    Therapist:
                                                    {{ $appointment->therapist->name }}
                                                </p>
                                            @endif

                                            {{-- Date --}}
                                            <p class="text-sm font-bold text-gray-800 truncate">
                                                {{ $appointment->start_datetime->format('D, M d, Y') }}
                                            </p>

                                            {{-- Time --}}
                                            <p class="text-sm font-bold text-gray-800 truncate">
                                                {{ $appointment->start_datetime->format('h:i A') }}

                                                @if ($appointment->end_datetime)
                                                    -
                                                    {{ $appointment->end_datetime->format('h:i A') }}
                                                @endif
                                            </p>

                                        </div>

                                        {{-- Status --}}
                                        @if ($appointment->status === \App\Enums\Admin\Appointment\AppointmentStatus::CONFIRMED)
                                            <span
                                                class="shrink-0 rounded-full
                                       bg-green-100 px-2 py-1
                                       text-[9px] font-medium
                                       text-green-700">
                                                Confirmed
                                            </span>
                                        @elseif ($appointment->status === \App\Enums\Admin\Appointment\AppointmentStatus::PENDING)
                                            <span
                                                class="shrink-0 rounded-full
                                       bg-yellow-100 px-2 py-1
                                       text-[9px] font-medium
                                       text-yellow-700">
                                                Pending
                                            </span>
                                        @endif

                                    </div>
                                </div>

                            @empty

                                <div
                                    class="rounded-lg bg-gray-50
                           border border-gray-100 px-3 py-3">
                                    <p class="text-[10px] text-gray-500">
                                        No upcoming appointments.
                                    </p>
                                </div>
                            @endforelse

                        </div>

                        {{-- Show More / Show Less --}}
                        @if ($upcomingAppointments->count() > 3)
                            <div class="flex justify-center mt-3">

                                <button type="button" @click="showAll = !showAll"
                                    class="flex items-center justify-center
                           w-8 h-8 rounded-full
                           text-gray-400 hover:text-[#6F4E37]
                           hover:bg-gray-100
                           transition"
                                    :aria-label="showAll ? 'Show fewer appointments' : 'Show all appointments'">

                                    {{-- Arrow --}}
                                    <svg class="w-4 h-4 transition-transform duration-200"
                                        :class="{ 'rotate-180': showAll }" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>

                                </button>

                            </div>
                        @endif

                    </div>
                </section>



            </aside>

        </div>

    </div>

@endsection

{{-- PAGE-SPECIFIC CSS --}}

@push('styles')
    <style>
        .calendar-day {
            min-height: 25px;
        }

        @media (max-width: 640px) {
            .calendar-day {
                min-height: 38px;
            }
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 9999px;
        }

        /*
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |--------------------------------------------------------------------------
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Appointment Hover Popup
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |--------------------------------------------------------------------------
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    */

        .calendar-popup {
            visibility: hidden;
            opacity: 0;
            transform: translateY(4px);
            transition: all 0.15s ease;
            pointer-events: none;
        }

        .calendar-day:hover .calendar-popup {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /*
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |--------------------------------------------------------------------------
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Hover Highlight
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |--------------------------------------------------------------------------
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    */

        .calendar-highlight {
            opacity: 0;
            transition: opacity 0.15s ease;
            pointer-events: none;
        }

        .calendar-day:hover .calendar-highlight {
            opacity: 1;
        }
    </style>
@endpush


{{-- ================================================================
    PAGE-SPECIFIC JAVASCRIPT
================================================================ --}}

@push('scripts')
    <script>
        function dashboardCalendar(events) {

            return {

                /*
                |--------------------------------------------------------------------------
                | Appointment Events
                |--------------------------------------------------------------------------
                */

                events: events || [],


                /*
                |--------------------------------------------------------------------------
                | Current Calendar Date
                |--------------------------------------------------------------------------
                */

                currentDate: new Date(),


                /*
                |--------------------------------------------------------------------------
                | Weekday Names
                |--------------------------------------------------------------------------
                */

                weekdays: [
                    'Sun',
                    'Mon',
                    'Tue',
                    'Wed',
                    'Thu',
                    'Fri',
                    'Sat'
                ],


                /*
                |--------------------------------------------------------------------------
                | Current Month Name
                |--------------------------------------------------------------------------
                */

                get monthName() {

                    return this.currentDate.toLocaleDateString(
                        'en-US', {
                            month: 'short',
                            year: 'numeric'
                        }
                    );

                },


                /*
                |--------------------------------------------------------------------------
                | Generate Calendar Days
                |--------------------------------------------------------------------------
                */

                get calendarDays() {

                    const year =
                        this.currentDate.getFullYear();

                    const month =
                        this.currentDate.getMonth();


                    const firstDay =
                        new Date(
                            year,
                            month,
                            1
                        );


                    const lastDay =
                        new Date(
                            year,
                            month + 1,
                            0
                        );


                    const previousMonthLastDay =
                        new Date(
                            year,
                            month,
                            0
                        ).getDate();


                    const days = [];


                    /*
                    |--------------------------------------------------------------------------
                    | Previous Month Days
                    |--------------------------------------------------------------------------
                    */

                    for (
                        let i = firstDay.getDay() - 1; i >= 0; i--
                    ) {

                        const date =
                            new Date(
                                year,
                                month - 1,
                                previousMonthLastDay - i
                            );


                        days.push(
                            this.createDay(
                                date,
                                false
                            )
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Current Month Days
                    |--------------------------------------------------------------------------
                    */

                    for (
                        let day = 1; day <= lastDay.getDate(); day++
                    ) {

                        const date =
                            new Date(
                                year,
                                month,
                                day
                            );


                        days.push(
                            this.createDay(
                                date,
                                true
                            )
                        );

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Next Month Days
                    |--------------------------------------------------------------------------
                    |
                    | 42 cells = 6 weeks × 7 days
                    |
                    */

                    let nextDay = 1;

                    while (days.length < 42) {

                        const date =
                            new Date(
                                year,
                                month + 1,
                                nextDay
                            );


                        days.push(
                            this.createDay(
                                date,
                                false
                            )
                        );


                        nextDay++;

                    }


                    return days;

                },


                /*
                |--------------------------------------------------------------------------
                | Create Calendar Day
                |--------------------------------------------------------------------------
                */

                createDay(date, currentMonth) {

                    const dateString =
                        date.getFullYear() +
                        '-' +
                        String(
                            date.getMonth() + 1
                        ).padStart(2, '0') +
                        '-' +
                        String(
                            date.getDate()
                        ).padStart(2, '0');


                    const today = new Date();


                    const todayString =
                        today.getFullYear() +
                        '-' +
                        String(
                            today.getMonth() + 1
                        ).padStart(2, '0') +
                        '-' +
                        String(
                            today.getDate()
                        ).padStart(2, '0');


                    return {

                        number: date.getDate(),

                        date: dateString,

                        currentMonth: currentMonth,

                        isToday: dateString === todayString,

                        events: this.events.filter(
                            event =>
                            event.date === dateString
                        )

                    };

                },


                /*
                |--------------------------------------------------------------------------
                | Format Date
                |--------------------------------------------------------------------------
                */

                formatDate(dateString) {

                    const date =
                        new Date(
                            dateString + 'T00:00:00'
                        );


                    return date.toLocaleDateString(
                        'en-US', {
                            weekday: 'short',
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric'
                        }
                    );

                },



                /*
                |--------------------------------------------------------------------------
                | Normalize Appointment Status
                |--------------------------------------------------------------------------
                */

                normalizeStatus(status) {
                    return String(status ?? '')
                        .toLowerCase()
                        .trim()
                        .replace(/[_-]+/g, ' ');
                },

                /*
                |--------------------------------------------------------------------------
                | Appointment Status Label
                |--------------------------------------------------------------------------
                */

                statusLabel(status) {

                    const normalized = this.normalizeStatus(status);

                    const labels = {
                        pending: 'Pending',
                        confirm: 'Confirmed',
                        confirmed: 'Confirmed',
                        completed: 'Completed',
                        rejected: 'Rejected',
                        cancelled: 'Cancelled',
                        'no show': 'No Show',
                        failed: 'Failed',
                    };

                    return labels[normalized] ?? 'Unknown';
                },

                /*
                |--------------------------------------------------------------------------
                | Calendar Indicator Colors
                |--------------------------------------------------------------------------
                */

                statusIndicatorClass(status) {

                    const normalized = this.normalizeStatus(status);

                    const colors = {
                        pending: 'bg-[#849753]',
                        confirm: 'bg-[#849753]',
                        confirmed: 'bg-[#849753]',
                        completed: 'bg-[#849753]',
                        rejected: 'bg-[#849753]',
                        cancelled: 'bg-[#849753]',
                        'no show': 'bg-[#849753]',
                        failed: 'bg-[#849753]',
                    };

                    return colors[normalized] ?? 'bg-gray-400';
                },

                /*
                |--------------------------------------------------------------------------
                | Popup Status Badge Colors
                |--------------------------------------------------------------------------
                */

                statusBadgeClass(status) {

                    const normalized = this.normalizeStatus(status);

                    const colors = {
                        pending: 'bg-[#849753] text-white',
                        confirm: 'bg-[#849753] text-white',
                        confirmed: 'bg-[#849753] text-white',
                        completed: 'bg-[#849753] text-white',
                        rejected: 'bg-[#849753] text-white',
                        cancelled: 'bg-[#849753] text-white',
                        'no show': 'bg-[#849753] text-white',
                        failed: 'bg-[#849753] text-white',
                    };

                    return colors[normalized] ?? 'bg-gray-100 text-gray-600';
                },



                /*
                |--------------------------------------------------------------------------
                | Previous Month
                |--------------------------------------------------------------------------
                */

                previousMonth() {

                    this.currentDate =
                        new Date(
                            this.currentDate.getFullYear(),
                            this.currentDate.getMonth() - 1,
                            1
                        );

                },


                /*
                |--------------------------------------------------------------------------
                | Next Month
                |--------------------------------------------------------------------------
                */

                nextMonth() {

                    this.currentDate =
                        new Date(
                            this.currentDate.getFullYear(),
                            this.currentDate.getMonth() + 1,
                            1
                        );

                },


                /*
                |--------------------------------------------------------------------------
                | Go To Today
                |--------------------------------------------------------------------------
                */

                goToToday() {

                    this.currentDate =
                        new Date();

                }

            };

        }
    </script>
@endpush
