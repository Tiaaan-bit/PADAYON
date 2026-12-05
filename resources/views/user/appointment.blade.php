@extends('layouts.user')

@section('title', 'Padayon Massage Center - Book Appointment')

@section('content')

    @php
        $servicesData = $services
            ->map(function ($service) {
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'description' => $service->description,
                    'duration_minutes' => (int) $service->duration_minutes,
                    'price' => (float) $service->price,
                ];
            })
            ->values();

        $therapistsData = $therapists
            ->map(function ($therapist) {
                return [
                    'id' => $therapist->id,
                    'name' => $therapist->name,
                    'image' => $therapist->image,
                ];
            })
            ->values();

        $addOnsData = $addOns
            ->map(function ($addOn) {
                return [
                    'id' => $addOn->id,
                    'name' => $addOn->name,
                    'price' => (float) $addOn->price,
                    'duration_minutes' => (int) $addOn->duration_minutes,
                ];
            })
            ->values();

        /*
    |--------------------------------------------------------------------------
    | IMPORTANT:
    | Manila date comes from Laravel/server.
    |--------------------------------------------------------------------------
    */

        $manilaToday = now('Asia/Manila')->format('Y-m-d');
    @endphp


    <div x-data="appointmentWizard(
        @js(old('service_id', '')),
        @js(old('therapist_id', '')),
        @js(old('level', '')),
        @js(old('add_on_id', '')),
        @js(old('has_previous_operations', '')),
        @js(old('body_problem', '')),
        @js(old('appointment_date', '')),
        @js(old('appointment_time', '')),
        @js(old('payment_method', '')),
        @js(old('payment_type', '')),
        @js($servicesData),
        @js($therapistsData),
        @js($addOnsData),
        @js(route('user.appointments.availableSlots')),
        @js(route('user.appointments.availableTherapists')),
        @js(route('user.appointments.store')),
        @js($manilaToday)
    )" x-init="init()" x-cloak class="px-4 sm:px-6 lg:px-8 py-6">

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            {{-- ============================================================
        LEFT
        ============================================================ --}}

            <div class="xl:col-span-2">

                <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

                    {{-- HEADER --}}

                    <div class="p-6 border-b bg-[#849753] border-gray-100">

                        <h1 class="text-2xl font-bold text-white">
                            Book an Appointment
                        </h1>

                    </div>


                    {{-- STEP INDICATOR --}}

                    <div class="px-6 py-5 border-b border-gray-100">

                        <div class="grid grid-cols-4 items-center">

                            <template x-for="number in [1,2,3,4]" :key="number">

                                <div class="flex justify-center">

                                    <button type="button" @click="goToStep(number)"
                                        class="flex items-center justify-center
                                           w-9 h-9 rounded-full
                                           text-sm font-semibold
                                           transition"
                                        :class="step === number ?
                                            'bg-[#849753] text-white' :
                                            step > number ?
                                            'bg-[#849753]/20 text-[#849753]' :
                                            'bg-gray-100 text-gray-400'"
                                        x-text="number"></button>

                                </div>

                            </template>

                        </div>


                        <div class="grid grid-cols-4 mt-3 text-xs text-gray-500">

                            <span class="text-center">
                                Service
                            </span>

                            <span class="text-center">
                                Therapist
                            </span>

                            <span class="text-center">
                                Schedule
                            </span>

                            <span class="text-center">
                                Payment
                            </span>

                        </div>

                    </div>


                    {{-- FORM --}}

                    <form method="POST" :action="storeUrl" class="p-6" @submit="beforeSubmit($event)">

                        @csrf

                        <input type="hidden" name="service_id" x-model="service_id">

                        <input type="hidden" name="therapist_id" x-model="therapist_id">

                        <input type="hidden" name="level" x-model="level">

                        <input type="hidden" name="add_on_id" x-model="add_on_id">

                        <input type="hidden" name="has_previous_operations" x-model="has_previous_operations">

                        <input type="hidden" name="body_problem" x-model="body_problem">

                        <input type="hidden" name="appointment_date" x-model="appointment_date">

                        <input type="hidden" name="appointment_time" x-model="appointment_time">

                        <input type="hidden" name="payment_method" x-model="payment_method">

                        <input type="hidden" name="payment_type" x-model="payment_type">




                        {{-- ========================================================
                    STEP 1
                    ========================================================= --}}

                        <div x-show="step === 1">

                            <div class="mb-6">

                                <h2 class="text-xl font-bold text-gray-800">
                                    Choose your service
                                </h2>

                            </div>


                            {{-- SERVICE FILTER --}}

                            <div class="flex flex-wrap gap-2 mb-6">

                                <template x-for="filter in serviceFilters" :key="filter">

                                    <button type="button" @click="serviceFilter = filter"
                                        class="px-4 py-2 rounded-full text-sm font-medium transition"
                                        :class="serviceFilter === filter ?
                                            'bg-[#849753] text-white' :
                                            'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                        x-text="filter"></button>

                                </template>

                            </div>


                            {{-- SERVICES --}}

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <template x-for="service in filteredServices" :key="service.id">

                                    <label class="relative cursor-pointer">

                                        <input type="radio" :value="service.id" x-model="service_id"
                                            class="peer sr-only">

                                        <div
                                            class="h-full border-2 border-gray-200
                                               rounded-2xl p-5 transition
                                               peer-checked:border-[#849753]
                                               peer-checked:bg-[#849753]/5
                                               hover:border-[#849753]/50">

                                            <div class="flex justify-between gap-4">

                                                <div>

                                                    <h3 class="font-semibold text-gray-800" x-text="service.name"></h3>

                                                    <p class="text-sm text-gray-500 mt-1"
                                                        x-text="service.description || ''"></p>

                                                </div>

                                                <div class="text-right shrink-0">

                                                    <p class="font-bold text-[#849753]">

                                                        ₱<span x-text="formatMoney(service.price)"></span>

                                                    </p>

                                                    <p class="text-xs text-gray-500 mt-1">

                                                        <span x-text="service.duration_minutes"></span>

                                                        min

                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                    </label>

                                </template>

                            </div>


                            {{-- LEVEL --}}

                            <div class="mt-8">

                                <h3 class="font-semibold text-gray-800 mb-3">
                                    Massage Level
                                </h3>

                                <div class="grid grid-cols-3 gap-3">

                                    <template x-for="item in levels" :key="item.value">

                                        <label class="cursor-pointer">

                                            <input type="radio" :value="item.value" x-model="level"
                                                class="peer sr-only">

                                            <div
                                                class="text-center border-2 border-gray-200
                                                   rounded-xl py-3
                                                   peer-checked:border-[#849753]
                                                   peer-checked:bg-[#849753]/5">

                                                <span class="text-sm font-medium" x-text="item.label"></span>

                                            </div>

                                        </label>

                                    </template>

                                </div>

                            </div>


                            {{-- ADD-ONS --}}

                            <div class="mt-8">

                                <h3 class="font-semibold text-gray-800 mb-3">
                                    Add-on
                                </h3>

                                <div class="space-y-3">

                                    <label class="cursor-pointer block">

                                        <input type="radio" value="" x-model="add_on_id" class="peer sr-only">

                                        <div
                                            class="border-2 border-gray-200
                                               rounded-xl p-4
                                               peer-checked:border-[#849753]
                                               peer-checked:bg-[#849753]/5">

                                            <div class="flex justify-between">

                                                <span class="font-medium">
                                                    No Add-on
                                                </span>

                                                <span class="text-gray-500">
                                                    Free
                                                </span>

                                            </div>

                                        </div>

                                    </label>


                                    <template x-for="addOn in addOns" :key="addOn.id">

                                        <label class="cursor-pointer block">

                                            <input type="radio" :value="addOn.id" x-model="add_on_id"
                                                class="peer sr-only">

                                            <div
                                                class="border-2 border-gray-200
                                                   rounded-xl p-4
                                                   peer-checked:border-[#849753]
                                                   peer-checked:bg-[#849753]/5">

                                                <div class="flex justify-between">

                                                    <div>

                                                        <span class="font-medium" x-text="addOn.name"></span>

                                                        <span class="text-xs text-gray-500 ml-2">

                                                            +

                                                            <span x-text="addOn.duration_minutes"></span>

                                                            min

                                                        </span>

                                                    </div>

                                                    <span class="font-semibold text-[#849753]">

                                                        +₱<span x-text="formatMoney(addOn.price)"></span>

                                                    </span>

                                                </div>

                                            </div>

                                        </label>

                                    </template>

                                </div>

                            </div>



                            {{-- PREVIOUS OPERATIONS --}}

                            <div class="mt-8">

                                <h3 class="font-semibold text-gray-800 mb-3">
                                    Have you had previous operations?
                                </h3>

                                <div class="grid grid-cols-2 gap-3">

                                    <template x-for="item in previousOperationOptions" :key="item.value">

                                        <label class="cursor-pointer">

                                            <input type="radio" :value="item.value"
                                                x-model="has_previous_operations" class="peer sr-only">

                                            <div
                                                class="text-center border-2 border-gray-200 rounded-xl p-3
                    peer-checked:border-[#849753]
                    peer-checked:bg-[#849753]/5
                    transition">

                                                <span x-text="item.label"></span>

                                            </div>

                                        </label>

                                    </template>

                                </div>

                            </div>


                            {{-- BODY PROBLEM --}}

                            <div class="mt-8" x-show="has_previous_operations === 'yes'" x-transition x-cloak>

                                <label class="block font-semibold text-gray-800 mb-2">
                                    Body Problem / Concern
                                    <span class="text-xs font-normal text-gray-400">
                                        (optional)
                                    </span>
                                </label>

                                <textarea x-model="body_problem" rows="4"
                                    class="w-full rounded-xl border-gray-300
        focus:border-[#849753]
        focus:ring-[#849753]"
                                    placeholder="Tell us about your previous operation, pain, discomfort or body concern...">
    </textarea>

                            </div>
                        </div>





                        {{-- ========================================================
    STEP 2: DATE AND THERAPIST
========================================================= --}}

                        <div x-show="step === 2">

                            <div class="mb-6">
                                <h2 class="text-xl font-bold text-gray-800">
                                    Choose your appointment date and therapist
                                </h2>
                            </div>

                            {{-- APPOINTMENT DATE --}}
                            <div class="mb-6">
                                <label class="block font-semibold text-gray-800 mb-2">
                                    Appointment Date
                                </label>

                                <input type="date" x-model="appointment_date" :min="today"
                                    class="w-full rounded-xl border-gray-300 focus:border-[#849753] focus:ring-[#849753]">
                            </div>

                            {{-- LOADING THERAPISTS --}}
                            <div x-show="loadingTherapists" class="py-10 text-center">
                                <div
                                    class="animate-spin w-8 h-8 border-4 border-gray-200 border-t-[#849753] rounded-full mx-auto">
                                </div>

                                <p class="text-sm text-gray-500 mt-3">
                                    Loading assigned therapists...
                                </p>
                            </div>

                            {{-- THERAPIST ERROR --}}
                            <div x-show="therapistsError && !loadingTherapists" x-cloak
                                class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                                <p class="text-sm font-medium text-amber-800" x-text="therapistsError"></p>

                                <button type="button" x-show="appointment_date" @click="loadTherapists()"
                                    class="mt-2 text-sm font-semibold text-[#6F4E37] underline">
                                    Try again
                                </button>
                            </div>

                            {{-- THERAPIST LIST --}}
                            <div x-show="!loadingTherapists && therapists.length > 0" x-cloak>
                                <h3 class="font-semibold text-gray-800 mb-3">
                                    Assigned Therapists
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    <template x-for="therapist in therapists" :key="therapist.id">

                                        <label class="cursor-pointer">

                                            <input type="radio" :value="therapist.id" x-model="therapist_id"
                                                class="peer sr-only">

                                            <div
                                                class="border-2 border-gray-200 rounded-2xl overflow-hidden bg-white
                        peer-checked:border-[#849753]
                        peer-checked:bg-[#849753]/5
                        transition hover:border-[#849753]/50 hover:shadow-md">

                                                <div class="relative h-60 bg-gray-100">

                                                    <template x-if="therapist.image">
                                                        <img :src="'/storage/' + therapist.image" :alt="therapist.name"
                                                            loading="lazy" decoding="async"
                                                            class="w-full h-full object-fill">
                                                    </template>

                                                    <template x-if="!therapist.image">
                                                        <div class="w-full h-full flex items-center justify-center">
                                                            <div
                                                                class="w-20 h-20 rounded-full bg-[#849753]/10 flex items-center justify-center">
                                                                <span class="text-2xl font-bold text-[#849753]"
                                                                    x-text="therapist.name?.charAt(0) || '?'"></span>
                                                            </div>
                                                        </div>
                                                    </template>

                                                </div>

                                                <div class="p-4 text-center">
                                                    <h3 class="font-semibold text-gray-800" x-text="therapist.name"></h3>

                                                    <p class="text-xs text-green-600 mt-1">
                                                        Assigned for this week
                                                    </p>
                                                </div>

                                            </div>

                                        </label>

                                    </template>

                                </div>
                            </div>

                            {{-- DATE NOT SELECTED --}}
                            <div x-show="!appointment_date && !loadingTherapists"
                                class="py-10 text-center bg-gray-50 rounded-2xl">
                                <div class="text-3xl mb-2">📅</div>

                                <p class="text-gray-500">
                                    Please select an appointment date to view assigned therapists.
                                </p>
                            </div>

                        </div>



                        {{-- ========================================================
                    STEP 3
                    ========================================================= --}}

                        <div x-show="step === 3">

                            <div class="mb-6">

                                <h2 class="text-xl font-bold text-gray-800">
                                    Choose your schedule
                                </h2>

                            </div>


                            {{-- ERROR --}}

                            <div x-show="availabilityError"
                                class="mb-5 rounded-2xl border border-red-200
                                   bg-red-50 p-4">

                                <p class="font-semibold text-red-800" x-text="availabilityError"></p>

                                <button type="button" @click="loadSlots()"
                                    class="mt-2 text-sm font-semibold text-red-700 underline">
                                    Try again
                                </button>

                            </div>


                            {{-- LEGEND --}}

                            <div x-show="!loadingSlots && appointment_date && availableSlots.length"
                                class="mb-5 p-4 rounded-2xl bg-gray-50 border border-gray-200">

                                <p class="text-xs font-bold text-gray-500 uppercase mb-4 text-center">
                                    Appointment Time
                                </p>

                                {{-- Slot Color Guide --}}
                                <div class="flex flex-wrap items-center justify-center gap-4">

                                    {{-- Available --}}
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                        <span class="text-xs font-medium text-gray-600">
                                            Available
                                        </span>
                                    </div>

                                    {{-- Booked --}}
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                        <span class="text-xs font-medium text-gray-600">
                                            Booked
                                        </span>
                                    </div>

                                    {{-- Adjust Time --}}
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                                        <span class="text-xs font-medium text-gray-600">
                                            Adjust Time
                                        </span>
                                    </div>

                                </div>
                            </div>


                            {{-- LOADING --}}

                            <div x-show="loadingSlots" class="py-10 text-center">

                                <div
                                    class="animate-spin w-8 h-8
                                       border-4 border-gray-200
                                       border-t-[#849753]
                                       rounded-full mx-auto">
                                </div>

                                <p class="text-sm text-gray-500 mt-3">
                                    Checking therapist availability...
                                </p>

                            </div>




                            {{-- SLOT LIST --}}
                            <div x-show="!loadingSlots && availableSlots.length"
                                class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                                <template x-for="slot in availableSlots" :key="slot.start + '-' + slot.status">
                                    <div class="h-full">

                                        {{-- =====================================================
                                             AVAILABLE
                                        ====================================================== --}}
                                        <template x-if="slot.status === 'available'">
                                            <button type="button" @click="selectSlot(slot)"
                                                class="w-full h-full text-left border-2 rounded-2xl p-4 transition duration-200"
                                                :class="appointment_time === slot.start ?
                                                    'border-[#849753] bg-green-500 ring-2 ring-[#849753]/20' :
                                                    'border-green-200 bg-green-500 hover:border-[#849753] hover:shadow-sm'">
                                                <div class="w-full">
                                                    <p class="w-full text-center text-sm font-bold text-white"
                                                        x-text="slot.label"></p>
                                                </div>

                                                <div x-show="appointment_time === slot.start" x-transition
                                                    class="mt-2 flex w-full justify-center">
                                                    <span
                                                        class="inline-flex items-center rounded-full bg-[#6F4E37] px-2.5 py-1 text-sm font-semibold text-white">
                                                        Selected
                                                    </span>
                                                </div>
                                            </button>
                                        </template>


                                        {{-- =====================================================
                                             BOOKED
                                        ====================================================== --}}
                                        <template x-if="slot.status === 'booked'">
                                            <div
                                                class="w-full h-full border-2 border-red-200 rounded-2xl bg-red-500 p-4 opacity-80 cursor-not-allowed">
                                                <div class="w-full">
                                                    <p class="w-full text-center text-sm font-bold text-white"
                                                        x-text="slot.label"></p>
                                                </div>
                                            </div>
                                        </template>


                                        {{-- =====================================================
                                             ADJUST SERVICE TIME
                                        ====================================================== --}}
                                        <template x-if="slot.status === 'adjust_service'">
                                            <button type="button"
                                                @click="
                                                    selectedAdjustSlot = slot;
                                                    showAdjustServiceModal = true;
                                                "
                                                class="w-full h-full text-left border-2 border-amber-300 rounded-2xl bg-amber-500 p-4 transition duration-200 hover:border-amber-500 hover:shadow-sm">
                                                <div class="w-full">
                                                    <p class="w-full text-center text-sm font-bold text-white"
                                                        x-text="slot.label"></p>
                                                </div>


                                            </button>
                                        </template>

                                    </div>
                                </template>
                            </div>


                            {{-- =============================================================
                                 ADJUST SERVICE TIME MODAL
                            ============================================================= --}}
                            <div x-show="showAdjustServiceModal" x-cloak x-transition.opacity
                                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                                @keydown.escape.window="showAdjustServiceModal = false">
                                {{-- BACKDROP --}}
                                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
                                    @click="showAdjustServiceModal = false"></div>

                                {{-- MODAL --}}
                                <div x-show="showAdjustServiceModal" x-transition @click.stop
                                    class="relative w-full max-w-lg max-h-[90vh] overflow-hidden rounded-3xl bg-white shadow-2xl">

                                    {{-- HEADER --}}
                                    <div
                                        class="flex items-start justify-between gap-4 border-b border-gray-100 p-5 sm:p-6">

                                        <div>
                                            <h3 class="text-lg sm:text-xl font-bold text-gray-900">
                                                Adjust Service Time
                                            </h3>

                                            <p class="text-sm text-gray-500 mt-1">
                                                The selected service is longer than the available time.
                                            </p>
                                        </div>

                                        <button type="button" @click="showAdjustServiceModal = false"
                                            class="shrink-0 rounded-full p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition"
                                            aria-label="Close">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>

                                    </div>


                                    {{-- CONTENT --}}
                                    <div class="max-h-[65vh] overflow-y-auto">

                                        {{-- TIME INFORMATION --}}
                                        <div class="p-5 sm:p-6">

                                            <div class="grid grid-cols-2 gap-3">

                                                <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4">
                                                    <p class="text-xs text-gray-500">
                                                        Available time
                                                    </p>

                                                    <p class="mt-1 text-lg font-bold text-gray-800">
                                                        <span x-text="selectedAdjustSlot?.available_minutes ?? 0"></span>
                                                        <span class="text-sm font-medium text-gray-500">
                                                            min
                                                        </span>
                                                    </p>
                                                </div>

                                                <div class="rounded-2xl border border-amber-100 bg-amber-50 p-4">
                                                    <p class="text-xs text-gray-500">
                                                        Required time
                                                    </p>

                                                    <p class="mt-1 text-lg font-bold text-gray-800">
                                                        <span x-text="selectedAdjustSlot?.required_minutes ?? 0"></span>
                                                        <span class="text-sm font-medium text-gray-500">
                                                            min
                                                        </span>
                                                    </p>
                                                </div>

                                            </div>

                                        </div>


                                        {{-- RECOMMENDATIONS --}}
                                        <template
                                            x-if="
                                                selectedAdjustSlot &&
                                                selectedAdjustSlot.recommendations &&
                                                selectedAdjustSlot.recommendations.length
                                            ">
                                            <div class="border-t border-amber-200 bg-amber-50/50 p-5 sm:p-6">

                                                <div class="mb-4">
                                                    <h4 class="text-sm font-bold text-amber-900">
                                                        Try a shorter service
                                                    </h4>

                                                    <p class="text-xs text-amber-700 mt-1">
                                                        Choose a service that fits within the available time.
                                                    </p>
                                                </div>


                                                <div class="space-y-3">

                                                    <template x-for="recommendation in selectedAdjustSlot.recommendations"
                                                        :key="recommendation.id">
                                                        <button type="button"
                                                            @click="
                                                                selectRecommendedService(
                                                                    recommendation.id,
                                                                    selectedAdjustSlot.start
                                                                );
                            
                                                                showAdjustServiceModal = false;
                                                            "
                                                            class="w-full text-left rounded-2xl border border-amber-200 bg-white p-4 transition hover:border-[#849753] hover:ring-2 hover:ring-[#849753]/10">

                                                            <div class="flex items-start justify-between gap-4">

                                                                <div class="min-w-0">

                                                                    <p class="font-semibold text-gray-800"
                                                                        x-text="recommendation.name"></p>

                                                                    <p class="text-xs text-gray-500 mt-1">

                                                                        <span
                                                                            x-text="recommendation.duration_minutes"></span>

                                                                        min service

                                                                        +

                                                                        <span
                                                                            x-text="selectedAddOn?.duration_minutes || 0"></span>

                                                                        min add-on

                                                                        =

                                                                        <span class="font-semibold"
                                                                            x-text="recommendation.total_duration"></span>

                                                                        min total

                                                                    </p>

                                                                </div>


                                                                <div class="text-right shrink-0">

                                                                    <p class="font-bold text-[#849753]">
                                                                        ₱<span
                                                                            x-text="formatMoney(recommendation.total_price)"></span>
                                                                    </p>

                                                                    <p class="text-xs text-[#849753] font-semibold mt-1">
                                                                        Choose
                                                                    </p>

                                                                </div>

                                                            </div>

                                                        </button>
                                                    </template>

                                                </div>

                                            </div>
                                        </template>


                                        {{-- NO RECOMMENDATION --}}
                                        <template
                                            x-if="
                                                selectedAdjustSlot &&
                                                (
                                                    !selectedAdjustSlot.recommendations ||
                                                    !selectedAdjustSlot.recommendations.length
                                                )
                                            ">
                                            <div class="border-t border-amber-200 p-5 sm:p-6">

                                                <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-800">
                                                    <p class="font-semibold">
                                                        No shorter service is available.
                                                    </p>

                                                    <p class="mt-1 text-xs">
                                                        Please choose another schedule or select a different service.
                                                    </p>
                                                </div>

                                            </div>
                                        </template>

                                    </div>


                                    {{-- FOOTER --}}
                                    <div class="border-t border-gray-100 bg-gray-50 p-4 sm:p-5">

                                        <button type="button" @click="showAdjustServiceModal = false"
                                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                                            Cancel
                                        </button>

                                    </div>

                                </div>
                            </div>




                            {{-- NO SLOTS --}}

                            <div x-show="
                                !loadingSlots &&
                                appointment_date &&
                                !availabilityError &&
                                availableSlots.length === 0
                            "
                                class="py-10 text-center bg-gray-50 rounded-2xl">

                                <div class="text-3xl mb-2">
                                    😔
                                </div>

                                <p class="font-semibold text-gray-700">
                                    No schedule is available for this date.
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Please try another date or therapist.
                                </p>

                            </div>


                            {{-- DATE NOT SELECTED --}}

                            <div x-show="!appointment_date" class="py-10 text-center bg-gray-50 rounded-2xl">

                                <div class="text-3xl mb-2">
                                    📅
                                </div>

                                <p class="text-gray-500">
                                    Please select an appointment date first.
                                </p>

                            </div>

                        </div>


                        {{-- ========================================================
                    STEP 4
                    ========================================================= --}}

                        <div x-show="step === 4">

                            <div class="mb-6">

                                <h2 class="text-xl font-bold text-gray-800">
                                    Payment
                                </h2>

                            </div>


                            {{-- PAYMENT METHOD --}}

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                <label class="cursor-pointer">

                                    <input type="radio" value="branch" x-model="payment_method" class="peer sr-only">

                                    <div
                                        class="border-2 border-gray-200 rounded-2xl p-5
                                           peer-checked:border-[#849753]
                                           peer-checked:bg-[#849753]/5">

                                        <h3 class="font-semibold">
                                            Pay at Counter
                                        </h3>

                                    </div>

                                </label>


                                <label class="cursor-pointer">

                                    <input type="radio" value="gcash" x-model="payment_method" class="peer sr-only">

                                    <div
                                        class="border-2 border-gray-200 rounded-2xl p-5
                                           peer-checked:border-[#849753]
                                           peer-checked:bg-[#849753]/5">

                                        <h3 class="font-semibold">
                                            GCash
                                        </h3>


                                    </div>

                                </label>

                            </div>


                            {{-- GCash TYPE --}}

                            <div x-show="payment_method === 'gcash'" class="mt-6">

                                <h3 class="font-semibold text-gray-800 mb-3">
                                    Payment Type
                                </h3>

                                <div class="grid grid-cols-2 gap-3">

                                    <label class="cursor-pointer">

                                        <input type="radio" value="full" x-model="payment_type"
                                            class="peer sr-only">

                                        <div
                                            class="border-2 border-gray-200 rounded-xl p-4
                                               peer-checked:border-[#849753]
                                               peer-checked:bg-[#849753]/5">

                                            <p class="font-semibold">
                                                Full Payment
                                            </p>

                                            <p class="text-sm text-gray-500 mt-1">

                                                ₱<span x-text="formatMoney(totalAmount)"></span>

                                            </p>

                                        </div>

                                    </label>


                                    <label class="cursor-pointer">

                                        <input type="radio" value="downpayment" x-model="payment_type"
                                            class="peer sr-only">

                                        <div
                                            class="border-2 border-gray-200 rounded-xl p-4
                                               peer-checked:border-[#849753]
                                               peer-checked:bg-[#849753]/5">

                                            <p class="font-semibold">
                                                50% Downpayment
                                            </p>

                                            <p class="text-sm text-gray-500 mt-1">

                                                ₱<span x-text="formatMoney(downpaymentAmount)"></span>

                                            </p>

                                        </div>

                                    </label>

                                </div>

                            </div>


                            {{-- PAYMENT INFORMATION --}}

                            <div x-show="payment_method"
                                class="mt-6 p-5 rounded-2xl
                                   bg-gray-50 border border-gray-200">

                                <div class="space-y-3">

                                    <div class="flex justify-between">

                                        <span class="text-gray-500">
                                            Appointment total
                                        </span>

                                        <span class="font-semibold">

                                            ₱<span x-text="formatMoney(totalAmount)"></span>

                                        </span>

                                    </div>


                                    <div x-show="payment_method === 'gcash'" class="flex justify-between">

                                        <span class="text-gray-500">
                                            Pay now
                                        </span>

                                        <span class="font-bold text-[#849753]">

                                            ₱<span x-text="formatMoney(paymentAmount)"></span>

                                        </span>

                                    </div>


                                    <div x-show="
                                        payment_method === 'gcash' &&
                                        payment_type === 'downpayment'
                                    "
                                        class="flex justify-between">

                                        <span class="text-gray-500">
                                            Remaining balance
                                        </span>

                                        <span class="font-semibold">

                                            ₱<span x-text="formatMoney(remainingBalance)"></span>

                                        </span>

                                    </div>


                                </div>

                            </div>

                            {{-- TERMS AND CONDITIONS --}}


                            <div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5" x-data="{ showTerms: false }">

                                {{-- Toggle Header --}}
                                <button type="button" @click="showTerms = !showTerms"
                                    class="flex w-full items-center justify-between gap-3 text-left">

                                    <div class="flex items-center gap-2">
                                        <svg class="h-5 w-5 text-[#849753]" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955
                                                                                                                                        11.955 0 0112 2.944a11.955
                                                                                                                                        11.955 0 01-8.618 3.04A12.02
                                                                                                                                        12.02 0 003 9c0 5.591 3.824
                                                                                                                                        10.29 9 11.622 5.176-1.332
                                                                                                                                        9-6.03 9-11.622 0-1.042-.133
                                                                                                                                        -2.052-.382-3.016z" />
                                        </svg>

                                        <div>
                                            <h3 class="font-bold text-gray-800">
                                                Terms and Conditions
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-[#6F4E37]"
                                            x-text="showTerms ? 'Hide Terms' : 'View Terms'"></span>

                                        <svg class="h-5 w-5 text-gray-500 transition-transform duration-200"
                                            :class="{ 'rotate-180': showTerms }" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </button>

                                {{-- Expandable Terms --}}
                                <div x-show="showTerms" x-collapse x-cloak class="mt-5 border-t border-gray-200 pt-5">

                                    <div class="space-y-4 text-sm text-gray-600">

                                        <div>
                                            <p class="font-semibold text-gray-800">1. Payment Policy</p>
                                            <p class="mt-1">
                                                Payments are subject to the center's refund policy.
                                                Payments are generally non-refundable once the service
                                                has been provided or the appointment has been used,
                                                except where a refund is required by applicable law or
                                                the center is unable to provide the booked service.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">2. Appointment Confirmation</p>
                                            <p class="mt-1">
                                                Submitting an appointment request does not automatically
                                                guarantee confirmation. Please wait for confirmation
                                                from Padayon Massage Center.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">3. Cancellation and No-Show Policy</p>
                                            <p class="mt-1">
                                                Please inform the center as early as possible if you
                                                cannot attend your scheduled appointment. Failure to
                                                attend without prior notice may affect your booking
                                                and payment according to the center's policy.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">4. Rescheduling Policy</p>
                                            <p class="mt-1">
                                                Rescheduling requests are subject to therapist and
                                                appointment availability. Please contact the center
                                                to request a schedule change.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">5. Therapist Availability</p>
                                            <p class="mt-1">
                                                If your selected therapist becomes unavailable, the
                                                center will contact you to discuss an alternative
                                                therapist or a rescheduled appointment. Your therapist
                                                will not be changed without your agreement.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">6. Customer Information and Safety</p>
                                            <p class="mt-1">
                                                Please provide accurate contact information and disclose
                                                relevant health concerns or previous operations before
                                                receiving the massage service.
                                            </p>
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-800">7. Late Arrival</p>
                                            <p class="mt-1">
                                                Arriving late may affect the duration of your massage
                                                session to avoid delaying other scheduled appointments.
                                            </p>
                                        </div>

                                    </div>
                                </div>

                                {{-- Agreement Checkbox (always visible) --}}
                                <div class="mt-5 border-t border-gray-200 pt-4">

                                    <label class="flex cursor-pointer items-start gap-3">

                                        <input type="checkbox" name="terms_accepted" value="1"
                                            x-model="terms_accepted" required
                                            class="h-5 w-5 rounded border-gray-300
                       text-[#849753] focus:ring-[#849753]">

                                        <span class="text-sm text-gray-700">
                                            I have read and agree to the
                                            <strong class="text-[#6F4E37]">
                                                Terms and Conditions
                                            </strong>
                                            of Padayon Massage Center.
                                            <span class="text-red-500">*</span>
                                        </span>
                                    </label>

                                </div>

                            </div>


                        </div>


                        {{-- NAVIGATION --}}

                        <div
                            class="flex justify-between items-center
                               mt-8 pt-6 border-t border-gray-100">

                            <button type="button" @click="prevStep()" x-show="step > 1"
                                class="px-5 py-3 rounded-xl
                                   border border-gray-300
                                   text-gray-700 hover:bg-gray-50">
                                Back
                            </button>


                            <div x-show="step === 1" class="ml-auto"></div>


                            <button type="button" x-show="step < 4" @click="nextStep()" :disabled="!canGoNext()"
                                class="px-6 py-3 rounded-xl
                                   bg-[#849753] text-white
                                   font-semibold
                                   disabled:opacity-50
                                   disabled:cursor-not-allowed
                                   hover:bg-[#6f8144]">
                                Continue
                            </button>


                            <button type="submit" x-show="step === 4" :disabled="!canGoNext() || submitting"
                                class="px-6 py-3 rounded-xl
        bg-[#849753] text-white
        font-semibold
        disabled:opacity-50
        disabled:cursor-not-allowed
        hover:bg-[#6f8144]">

                                <span x-show="!submitting">
                                    Confirm Appointment
                                </span>

                                <span x-show="submitting">
                                    Processing...
                                </span>

                            </button>

                        </div>

                    </form>
                    {{-- APPOINTMENT PROCESSING OVERLAY --}}
                    <div x-cloak x-show="submitting" x-transition.opacity
                        class="fixed inset-0 z-9999 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">

                        <div class="w-full max-w-sm rounded-3xl bg-white p-8 text-center shadow-2xl">

                            {{-- SPINNER --}}
                            <div
                                class="mx-auto mb-6 h-16 w-16 animate-spin rounded-full border-4 border-gray-200 border-t-[#849753]">
                            </div>

                            <h3 class="text-xl font-bold text-[#6F4E37]">
                                Processing Appointment
                            </h3>

                            <p class="mt-4 text-xs text-gray-400">
                                Please do not close or refresh this page.
                            </p>

                        </div>
                    </div>

                </div>

            </div>


            {{-- ============================================================
        RIGHT SIDE SUMMARY
        ============================================================ --}}

            <div class="xl:col-span-1">

                <div class="bg-white rounded-3xl shadow-lg sticky top-6 overflow-hidden">

                    <div class="p-6 bg-[#849753] text-white">

                        <h2 class="text-xl font-bold">
                            Booking Summary
                        </h2>

                    </div>


                    <div class="p-6 space-y-6">

                        {{-- SERVICE --}}

                        <div>

                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Service
                            </p>

                            <div class="flex justify-between gap-3 mt-1">


                                <div>
                                    <p class="text-sm text-gray-600">
                                        <span class="font-semibold text-gray-800"
                                            x-text="selectedService?.name || 'Not selected'"></span>/
                                        <span x-text="selectedService?.description || 'No description available'"></span>
                                    </p>


                                    <p x-show="selectedService" class="text-xs text-gray-500 mt-1">
                                        <span x-text="selectedService?.duration_minutes || 0"></span>
                                        minutes
                                    </p>
                                </div>


                                <button type="button" @click="goToStep(1)" class="text-xs text-[#849753] font-semibold">
                                    Change
                                </button>

                            </div>

                        </div>


                        <div class="border-t border-gray-100"></div>


                        {{-- ADD-ON --}}

                        <div>

                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Add-on
                            </p>

                            <div class="flex justify-between gap-3 mt-1">

                                <div>

                                    <p class="font-semibold text-gray-800" x-text="selectedAddOnName"></p>

                                    <p x-show="selectedAddOn" class="text-xs text-gray-500 mt-1">

                                        +

                                        <span x-text="selectedAddOn?.duration_minutes || 0"></span>

                                        minutes

                                    </p>

                                </div>

                                <button type="button" @click="goToStep(1)" class="text-xs text-[#849753] font-semibold">
                                    Change
                                </button>

                            </div>

                        </div>


                        <div class="border-t border-gray-100"></div>


                        {{-- THERAPIST --}}

                        <div>

                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Therapist
                            </p>

                            <div class="flex justify-between gap-3 mt-1">

                                <p class="font-semibold text-gray-800" x-text="selectedTherapistName || 'Not selected'">
                                </p>

                                <button type="button" @click="goToStep(2)" class="text-xs text-[#849753] font-semibold">
                                    Change
                                </button>

                            </div>

                        </div>


                        <div class="border-t border-gray-100"></div>


                        {{-- SCHEDULE --}}

                        <div>

                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Schedule
                            </p>

                            <div class="flex justify-between gap-3 mt-1">

                                <div>

                                    <p class="font-semibold text-gray-800" x-text="appointment_date || 'Not selected'">
                                    </p>

                                    <p x-show="selectedSlotLabel" class="text-xs text-gray-500 mt-1"
                                        x-text="selectedSlotLabel"></p>

                                </div>

                                <button type="button" @click="goToStep(3)" class="text-xs text-[#849753] font-semibold">
                                    Change
                                </button>

                            </div>

                        </div>


                        <div class="border-t border-gray-100"></div>


                        {{-- PAYMENT --}}

                        <div>

                            <p class="text-xs text-gray-400 uppercase font-semibold">
                                Payment
                            </p>

                            <div class="flex justify-between gap-3 mt-1">

                                <div>

                                    <p class="font-semibold text-gray-800" x-text="paymentMethodLabel"></p>

                                    <p x-show="payment_type" class="text-xs text-gray-500 mt-1"
                                        x-text="paymentTypeLabel"></p>

                                </div>

                                <button type="button" @click="goToStep(4)" class="text-xs text-[#849753] font-semibold">
                                    Change
                                </button>

                            </div>

                        </div>


                        <div class="border-t border-gray-100"></div>


                        {{-- DURATION --}}

                        <div class="flex justify-between">

                            <span class="text-gray-500">
                                Total Duration
                            </span>

                            <span class="font-bold text-gray-800">

                                <span x-text="totalDuration"></span>
                                min

                            </span>

                        </div>


                        {{-- TOTAL --}}

                        <div class="flex justify-between items-center">

                            <span class="text-gray-500">
                                Total Amount
                            </span>

                            <span class="text-2xl font-bold text-[#849753]">

                                ₱<span x-text="formatMoney(totalAmount)"></span>

                            </span>

                        </div>


                        {{-- PAY NOW --}}

                        <div x-show="payment_method === 'gcash'"
                            class="p-4 rounded-xl bg-[#849753]/10
                               border border-[#849753]/20">

                            <div class="flex justify-between">

                                <span class="text-sm text-gray-600">
                                    Pay now
                                </span>

                                <span class="font-bold text-[#849753]">

                                    ₱<span x-text="formatMoney(paymentAmount)"></span>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')
    <script>
        function appointmentWizard(
            oldServiceId = '',
            oldTherapistId = '',
            oldLevel = '',
            oldAddOnId = '',
            oldPreviousOps = '',
            oldBodyProblem = '',
            oldDate = '',
            oldTime = '',
            oldPaymentMethod = '',
            oldPaymentType = '',
            services = [],
            therapists = [],
            addOns = [],
            availableSlotsUrl = '',
            availableTherapistsUrl = '',
            storeUrl = '',
            manilaToday = ''
        ) {

            return {

                /*
                |--------------------------------------------------------------------------
                | Wizard
                |--------------------------------------------------------------------------
                */


                step: 1,

                submitting: false,

                /*
                |--------------------------------------------------------------------------
                | Data
                |--------------------------------------------------------------------------
                */

                services,
                therapists,
                addOns,


                availableSlots: [],

                loadingSlots: false,

                availabilityError: '',

                availableSlotsUrl,

                availableTherapistsUrl,

                storeUrl,

                today: manilaToday,

                loadingTherapists: false,

                therapistsError: '',

                therapistRequestId: 0,

                showAdjustServiceModal: false,
                selectedAdjustSlot: null,

                /*
                |--------------------------------------------------------------------------
                | Form
                |--------------------------------------------------------------------------
                */

                service_id: oldServiceId || '',

                therapist_id: oldTherapistId || '',

                level: oldLevel || '',

                add_on_id: oldAddOnId || '',

                has_previous_operations: oldPreviousOps || '',

                body_problem: oldBodyProblem || '',

                appointment_date: oldDate || '',

                appointment_time: oldTime || '',

                payment_method: oldPaymentMethod || '',

                payment_type: oldPaymentType || '',

                terms_accepted: false,

                /*
                |--------------------------------------------------------------------------
                | Service Filters
                |--------------------------------------------------------------------------
                */

                serviceFilter: services.length ?
                    services[0].name : '',

                get serviceFilters() {

                    return [
                        ...new Set(
                            this.services
                            .map(service => service.name)
                            .filter(Boolean)
                        )
                    ];
                },

                /*
                |--------------------------------------------------------------------------
                | Options
                |--------------------------------------------------------------------------
                */

                levels: [{
                        value: 'gentle',
                        label: 'Gentle'
                    },
                    {
                        value: 'mild',
                        label: 'Mild'
                    },
                    {
                        value: 'hard',
                        label: 'Hard'
                    }
                ],

                previousOperationOptions: [{
                        value: 'yes',
                        label: 'Yes'
                    },
                    {
                        value: 'no',
                        label: 'No'
                    }
                ],

                /*
                |--------------------------------------------------------------------------
                | Initialization
                |--------------------------------------------------------------------------
                */

                async init() {

                    /*
                    |--------------------------------------------------------------------------
                    | Appointment Date
                    |--------------------------------------------------------------------------
                    | Load therapists whenever the selected date changes.
                    | Clear the previous therapist and time selection.
                    |--------------------------------------------------------------------------
                    */

                    this.$watch('appointment_date', async () => {

                        this.therapist_id = '';
                        this.appointment_time = '';

                        this.availableSlots = [];
                        this.availabilityError = '';

                        this.showAdjustServiceModal = false;
                        this.selectedAdjustSlot = null;

                        await this.loadTherapists();
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | Service
                    |--------------------------------------------------------------------------
                    */

                    this.$watch('service_id', async () => {

                        if (
                            this.step === 3 &&
                            this.therapist_id &&
                            this.appointment_date
                        ) {
                            await this.loadSlots();
                        } else {
                            this.appointment_time = '';
                        }
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | Add-on
                    |--------------------------------------------------------------------------
                    */

                    this.$watch('add_on_id', async () => {

                        if (
                            this.step === 3 &&
                            this.service_id &&
                            this.therapist_id &&
                            this.appointment_date
                        ) {
                            await this.loadSlots();
                        } else {
                            this.appointment_time = '';
                        }
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | Therapist
                    |--------------------------------------------------------------------------
                    */

                    this.$watch('therapist_id', async () => {

                        if (
                            this.step === 3 &&
                            this.service_id &&
                            this.therapist_id &&
                            this.appointment_date
                        ) {
                            await this.loadSlots();
                        } else {
                            this.appointment_time = '';
                        }
                    });

                    /*
                    |--------------------------------------------------------------------------
                    | Restore Old Form Data
                    |--------------------------------------------------------------------------
                    */

                    if (this.appointment_date) {

                        const previousTherapistId = this.therapist_id;
                        const previousTime = this.appointment_time;

                        await this.loadTherapists(previousTherapistId);

                        await this.$nextTick();

                        this.appointment_time = previousTime;
                    }
                },

                /*
                |--------------------------------------------------------------------------
                | Filtered Services
                |--------------------------------------------------------------------------
                */

                get filteredServices() {

                    if (!this.serviceFilter) {
                        return this.services;
                    }

                    return this.services.filter(
                        service =>
                        String(service.name || '')
                        .toLowerCase()
                        .includes(
                            String(this.serviceFilter)
                            .toLowerCase()
                        )
                    );
                },

                /*
                |--------------------------------------------------------------------------
                | Selected Service
                |--------------------------------------------------------------------------
                */

                get selectedService() {

                    return this.services.find(
                        service =>
                        String(service.id) ===
                        String(this.service_id)
                    ) || null;
                },

                get selectedServiceName() {

                    return this.selectedService ?
                        this.selectedService.name :
                        '';
                },

                /*
                |--------------------------------------------------------------------------
                | Selected Therapist
                |--------------------------------------------------------------------------
                */

                get selectedTherapist() {

                    return this.therapists.find(
                        therapist =>
                        String(therapist.id) ===
                        String(this.therapist_id)
                    ) || null;
                },

                get selectedTherapistName() {

                    return this.selectedTherapist ?
                        this.selectedTherapist.name :
                        '';
                },

                /*
                |--------------------------------------------------------------------------
                | Selected Add-on
                |--------------------------------------------------------------------------
                */

                get selectedAddOn() {

                    return this.addOns.find(
                        addOn =>
                        String(addOn.id) ===
                        String(this.add_on_id)
                    ) || null;
                },

                get selectedAddOnName() {

                    return this.selectedAddOn ?
                        this.selectedAddOn.name :
                        'None';
                },

                /*
                |--------------------------------------------------------------------------
                | Total Duration
                |--------------------------------------------------------------------------
                */

                get totalDuration() {

                    const serviceDuration =
                        Number(
                            this.selectedService
                            ?.duration_minutes || 0
                        );

                    const addOnDuration =
                        Number(
                            this.selectedAddOn
                            ?.duration_minutes || 0
                        );

                    return serviceDuration +
                        addOnDuration;
                },

                /*
                |--------------------------------------------------------------------------
                | Total Amount
                |--------------------------------------------------------------------------
                */

                get totalAmount() {

                    const servicePrice =
                        Number(
                            this.selectedService
                            ?.price || 0
                        );

                    const addOnPrice =
                        Number(
                            this.selectedAddOn
                            ?.price || 0
                        );

                    return servicePrice +
                        addOnPrice;
                },

                /*
                |--------------------------------------------------------------------------
                | Downpayment
                |--------------------------------------------------------------------------
                */

                get downpaymentAmount() {

                    return Math.round(
                        this.totalAmount * 0.5 * 100
                    ) / 100;
                },

                /*
                |--------------------------------------------------------------------------
                | Payment Amount
                |--------------------------------------------------------------------------
                */

                get paymentAmount() {

                    if (this.payment_method === 'branch') {
                        return 0;
                    }

                    if (
                        this.payment_type === 'downpayment'
                    ) {
                        return this.downpaymentAmount;
                    }

                    return this.totalAmount;
                },

                /*
                |--------------------------------------------------------------------------
                | Remaining Balance
                |--------------------------------------------------------------------------
                */

                get remainingBalance() {

                    return Math.max(
                        0,
                        this.totalAmount -
                        this.paymentAmount
                    );
                },

                /*
                |--------------------------------------------------------------------------
                | Selected Slot
                |--------------------------------------------------------------------------
                */

                get selectedSlot() {

                    return this.availableSlots.find(
                        slot =>
                        String(slot.start) ===
                        String(this.appointment_time) &&
                        slot.status === 'available'
                    ) || null;
                },

                get selectedSlotLabel() {

                    return this.selectedSlot ?
                        this.selectedSlot.label :
                        '';
                },

                /*
                |--------------------------------------------------------------------------
                | Selected Slot Date
                |--------------------------------------------------------------------------
                */

                get selectedSlotDateLabel() {

                    return this.selectedSlot ?
                        this.selectedSlot.date_label :
                        '';
                },

                /*
                |--------------------------------------------------------------------------
                | Payment Labels
                |--------------------------------------------------------------------------
                */

                get paymentMethodLabel() {

                    if (
                        this.payment_method === 'gcash'
                    ) {
                        return 'GCash';
                    }

                    if (
                        this.payment_method === 'branch'
                    ) {
                        return 'Pay at Counter';
                    }

                    return 'Not selected';
                },

                get paymentTypeLabel() {

                    if (
                        this.payment_type === 'full'
                    ) {
                        return 'Full Payment';
                    }

                    if (
                        this.payment_type === 'downpayment'
                    ) {
                        return '50% Downpayment';
                    }

                    return '';
                },

                /*
                |--------------------------------------------------------------------------
                | Money
                |--------------------------------------------------------------------------
                */

                formatMoney(value) {

                    return Number(value || 0)
                        .toLocaleString(
                            'en-PH', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }
                        );
                },

                /*
                |--------------------------------------------------------------------------
                | Can Continue
                |--------------------------------------------------------------------------
                */

                canGoNext() {

                    /*
                    |--------------------------------------------------------------------------
                    | Step 1
                    |--------------------------------------------------------------------------
                    */

                    if (this.step === 1) {

                        return Boolean(
                            this.service_id &&
                            this.level &&
                            this.has_previous_operations !== ''
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Step 2
                    |--------------------------------------------------------------------------
                    */

                    if (this.step === 2) {

                        return Boolean(
                            this.appointment_date &&
                            this.therapist_id &&
                            !this.loadingTherapists
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Step 3
                    |--------------------------------------------------------------------------
                    */

                    if (this.step === 3) {

                        return Boolean(
                            this.appointment_date &&
                            this.appointment_time &&
                            this.selectedSlot
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Step 4
                    |--------------------------------------------------------------------------
                    */

                    if (this.step === 4) {

                        return Boolean(
                            this.payment_method &&
                            (
                                this.payment_method !== 'gcash' ||
                                this.payment_type
                            ) &&
                            this.terms_accepted
                        );
                    }

                    return false;
                },

                /*
                |--------------------------------------------------------------------------
                | Next
                |--------------------------------------------------------------------------
                */

                async nextStep() {

                    if (!this.canGoNext()) {
                        return;
                    }

                    if (this.step < 4) {
                        this.step++;
                    }

                    if (
                        this.step === 3 &&
                        this.service_id &&
                        this.therapist_id &&
                        this.appointment_date
                    ) {

                        await this.loadSlots();
                    }
                },

                /*
                |--------------------------------------------------------------------------
                | Previous
                |--------------------------------------------------------------------------
                */

                prevStep() {

                    if (this.step > 1) {
                        this.step--;
                    }
                },

                /*
                |--------------------------------------------------------------------------
                | Go To Step
                |--------------------------------------------------------------------------
                */

                async goToStep(targetStep) {

                    if (targetStep === 1) {

                        this.step = 1;

                        return;
                    }

                    if (targetStep === 2) {

                        if (
                            this.service_id &&
                            this.level &&
                            this.has_previous_operations !== ''
                        ) {

                            this.step = 2;
                        }

                        return;
                    }

                    if (targetStep === 3) {

                        if (
                            this.service_id &&
                            this.level &&
                            this.has_previous_operations !== '' &&
                            this.appointment_date &&
                            this.therapist_id
                        ) {

                            this.step = 3;

                            await this.loadSlots();
                        }

                        return;
                    }

                    if (targetStep === 4) {

                        if (
                            this.service_id &&
                            this.level &&
                            this.has_previous_operations !== '' &&
                            this.therapist_id &&
                            this.appointment_date &&
                            this.selectedSlot
                        ) {

                            this.step = 4;
                        }
                    }
                },

                /*
                |--------------------------------------------------------------------------
                | Select Slot
                |--------------------------------------------------------------------------
                */

                selectSlot(slot) {

                    if (!slot) {
                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Only genuinely available slots can be selected.
                    |--------------------------------------------------------------------------
                    */

                    if (
                        slot.status !== 'available'
                    ) {
                        return;
                    }

                    this.appointment_time =
                        slot.start;
                },

                /*
                |--------------------------------------------------------------------------
                | Select Recommended Shorter Service
                |--------------------------------------------------------------------------
                */

                async selectRecommendedService(
                    serviceId,
                    slotStart
                ) {

                    this.service_id =
                        serviceId;

                    await this.$nextTick();

                    await this.loadSlots(
                        slotStart
                    );
                },

                /*
                |--------------------------------------------------------------------------
                | Load Availability
                |--------------------------------------------------------------------------
                |
                | preserveTime:
                |
                | When service/add-on/therapist changes, we try to keep the
                | same selected time if that time is still available.
                |
                |--------------------------------------------------------------------------
                */
                async loadTherapists(preserveTherapistId = '') {

                    const requestId = ++this.therapistRequestId;

                    this.therapistsError = '';

                    if (!this.appointment_date) {

                        this.therapists = [];
                        this.therapist_id = '';
                        this.loadingTherapists = false;

                        return;
                    }

                    this.loadingTherapists = true;

                    try {

                        const params = new URLSearchParams({
                            date: this.appointment_date
                        });

                        const response = await fetch(
                            `${this.availableTherapistsUrl}?${params.toString()}`, {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            }
                        );

                        let data;

                        try {
                            data = await response.json();
                        } catch (error) {
                            throw new Error('The server returned an invalid response.');
                        }

                        if (!response.ok) {
                            throw new Error(
                                data?.message || 'Unable to load therapists for this date.'
                            );
                        }

                        // Ignore responses from previously selected dates.
                        if (requestId !== this.therapistRequestId) {
                            return;
                        }

                        this.therapists = Array.isArray(data) ? data : [];

                        const matchingTherapist = this.therapists.find(
                            therapist =>
                            String(therapist.id) === String(preserveTherapistId)
                        );

                        this.therapist_id = matchingTherapist ?
                            matchingTherapist.id :
                            '';

                        if (this.therapists.length === 0) {
                            this.therapistsError =
                                'No therapists have been assigned to this week. Please choose another date.';
                        }

                    } catch (error) {

                        if (requestId !== this.therapistRequestId) {
                            return;
                        }

                        console.error('Therapist availability error:', error);

                        this.therapists = [];
                        this.therapist_id = '';

                        this.therapistsError =
                            error?.message || 'Unable to load therapists. Please try again.';

                    } finally {

                        if (requestId === this.therapistRequestId) {
                            this.loadingTherapists = false;
                        }
                    }
                },

                async loadSlots(
                    preserveTime = null
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | Remember current selection
                    |--------------------------------------------------------------------------
                    */

                    const previousTime =
                        preserveTime ||
                        this.appointment_time ||
                        '';

                    this.availableSlots = [];

                    this.availabilityError = '';

                    /*
                    |--------------------------------------------------------------------------
                    | Do NOT immediately clear appointment_time.
                    |
                    | We first check whether the previous time remains available.
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !this.service_id ||
                        !this.therapist_id ||
                        !this.appointment_date
                    ) {

                        this.appointment_time = '';

                        this.loadingSlots = false;

                        return;
                    }

                    this.loadingSlots = true;

                    try {

                        /*
                        |--------------------------------------------------------------------------
                        | Request Parameters
                        |--------------------------------------------------------------------------
                        */

                        const params =
                            new URLSearchParams({
                                therapist_id: this.therapist_id,

                                service_id: this.service_id,

                                add_on_id: this.add_on_id || '',

                                date: this.appointment_date
                            });

                        /*
                        |--------------------------------------------------------------------------
                        | Fetch Availability
                        |--------------------------------------------------------------------------
                        */

                        const response =
                            await fetch(
                                `${this.availableSlotsUrl}?${params.toString()}`, {
                                    method: 'GET',

                                    headers: {
                                        'Accept': 'application/json',

                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                }
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | Parse Response
                        |--------------------------------------------------------------------------
                        */

                        let data = null;

                        try {

                            data =
                                await response.json();

                        } catch (jsonError) {

                            throw new Error(
                                'The server returned an invalid response.'
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Server Error
                        |--------------------------------------------------------------------------
                        */

                        if (!response.ok) {

                            throw new Error(
                                data?.message ||
                                'Unable to load therapist availability.'
                            );
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Normalize Slots
                        |--------------------------------------------------------------------------
                        */

                        this.availableSlots =
                            Array.isArray(data) ?
                            data.map(
                                slot => ({

                                    ...slot,

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Status
                                    |--------------------------------------------------------------------------
                                    */

                                    status: slot.status ||
                                        'booked',

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Date Label
                                    |--------------------------------------------------------------------------
                                    */

                                    date_label: slot.date_label ||
                                        this.appointment_date,

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Available Minutes
                                    |--------------------------------------------------------------------------
                                    */

                                    available_minutes: Number(
                                        slot.available_minutes ||
                                        0
                                    ),

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Required Minutes
                                    |--------------------------------------------------------------------------
                                    */

                                    required_minutes: Number(
                                        slot.required_minutes ||
                                        this.totalDuration
                                    ),

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Recommendations
                                    |--------------------------------------------------------------------------
                                    */

                                    recommendations: Array.isArray(
                                            slot.recommendations
                                        ) ?
                                        slot.recommendations : []
                                })
                            ) : [];

                        /*
                        |--------------------------------------------------------------------------
                        | Restore Previously Selected Time
                        |--------------------------------------------------------------------------
                        |
                        | Only restore it if:
                        |
                        | 1. It still exists.
                        | 2. It is still available.
                        |--------------------------------------------------------------------------
                        */

                        const matchingSlot =
                            this.availableSlots.find(
                                slot =>
                                String(slot.start) ===
                                String(previousTime) &&
                                slot.status === 'available'
                            );

                        if (matchingSlot) {

                            this.appointment_time =
                                matchingSlot.start;

                        } else {

                            this.appointment_time = '';
                        }

                    } catch (error) {

                        console.error(
                            'Availability error:',
                            error
                        );

                        this.availableSlots = [];

                        this.appointment_time = '';

                        this.availabilityError =
                            error?.message ||
                            'Unable to load availability. Please try again.';

                    } finally {

                        this.loadingSlots = false;
                    }
                },

                /*
                |--------------------------------------------------------------------------
                | Submit
                |--------------------------------------------------------------------------
                */

                beforeSubmit(event) {

                    if (this.submitting) {

                        event.preventDefault();

                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Final browser-side validation
                    |--------------------------------------------------------------------------
                    |
                    | Server remains authoritative.
                    |--------------------------------------------------------------------------
                    */

                    if (!this.service_id) {

                        event.preventDefault();

                        this.step = 1;

                        return;
                    }

                    if (!this.therapist_id) {

                        event.preventDefault();

                        this.step = 2;

                        return;
                    }

                    if (
                        !this.appointment_date ||
                        !this.selectedSlot
                    ) {

                        event.preventDefault();

                        this.step = 3;

                        return;
                    }

                    if (!this.payment_method) {

                        event.preventDefault();

                        this.step = 4;

                        return;
                    }

                    if (
                        this.payment_method === 'gcash' &&
                        !this.payment_type
                    ) {

                        event.preventDefault();

                        this.step = 4;

                        return;
                    }

                    if (!this.terms_accepted) {

                        event.preventDefault();

                        this.step = 4;

                        alert('Please accept the Terms and Conditions before booking.');

                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Prevent Duplicate Submission
                    |--------------------------------------------------------------------------
                    */

                    this.submitting = true;
                }
            };
        }
    </script>
@endpush
