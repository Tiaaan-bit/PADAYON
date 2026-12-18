@extends('layouts.admin')

@section('title', 'Padayon Massage Center - Reports')

@section('content')

    <div class="min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">


            {{-- ========================================================= --}}
            {{-- HEADER --}}
            {{-- ========================================================= --}}

            <div class="mb-8">

                <div class="mb-8">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">

                        <div>
                            <h1 class="text-3xl font-bold text-gray-800">
                                Reports
                            </h1>

                        </div>

                        {{-- DOWNLOAD REPORT DROPDOWN --}}
                        <div class="relative" x-data="{ open: false }">

                            <button type="button" @click="open = !open" @click.outside="open = false"
                                class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-3 rounded-xl bg-[#849753] text-white font-semibold text-sm hover:bg-[#718443] transition shadow-sm">

                                <i class="fa-solid fa-download"></i>

                                Download Report

                                <i class="fa-solid fa-chevron-down text-xs transition-transform"
                                    :class="{ 'rotate-180': open }"></i>

                            </button>

                            <div x-cloak x-show="open" x-transition.origin.top.right
                                class="absolute right-0 mt-2 w-full sm:w-56 bg-white rounded-xl shadow-lg border border-gray-200 z-50 overflow-hidden">

                                <a href="{{ route('admin.reports.export.excel', request()->query()) }}"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-[#849753]/10 transition">

                                    <i class="fa-solid fa-file-excel text-green-600 text-lg"></i>

                                    <span>
                                        <span class="block font-semibold">Excel Spreadsheet</span>
                                        <span class="block text-xs text-gray-400">Download .xlsx</span>
                                    </span>

                                </a>

                                <div class="border-t border-gray-100"></div>

                                <a href="{{ route('admin.reports.export.pdf', request()->query()) }}"
                                    class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-[#849753]/10 transition">

                                    <i class="fa-solid fa-file-pdf text-red-600 text-lg"></i>

                                    <span>
                                        <span class="block font-semibold">PDF Document</span>
                                        <span class="block text-xs text-gray-400">Download .pdf</span>
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>


                    {{-- ===================================================== --}}
                    {{-- REPORT FILTERS --}}
                    {{-- ===================================================== --}}

                    <form method="GET" action="{{ route('admin.reports') }}"
                        class="w-full bg-white border-4 border-[#849753] rounded-2xl shadow-sm p-5">

                        <div class="flex flex-col xl:flex-row xl:items-end gap-4">

                            {{-- FILTER MODE --}}
                            <div class="w-full xl:w-52 shrink-0">

                                <label for="mode" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Report Filter
                                </label>

                                <select id="mode" name="mode"
                                    class="w-full rounded-lg border-2 border-[#849753] bg-white px-4 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">

                                    <option value="period" @selected($mode === 'period')>
                                        Preset Period
                                    </option>

                                    <option value="single" @selected($mode === 'single')>
                                        Specific Date
                                    </option>

                                    <option value="range" @selected($mode === 'range')>
                                        Custom Date Range
                                    </option>

                                    <option value="compare" @selected($mode === 'compare')>
                                        Compare Two Periods
                                    </option>

                                </select>

                            </div>

                            {{-- PRESET PERIOD --}}
                            <div id="periodFilter" class="{{ $mode !== 'period' ? 'hidden' : '' }} flex-1 min-w-0">

                                <label for="period" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Select Period
                                </label>

                                <select id="period" name="period"
                                    class="w-full rounded-lg border-2 border-[#849753] bg-white px-4 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">

                                    @foreach ($periodOptions as $value => $label)
                                        <option value="{{ $value }}" @selected($period === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            {{-- SPECIFIC DATE --}}
                            <div id="singleDateFilter" class="{{ $mode !== 'single' ? 'hidden' : '' }} flex-1 min-w-0">

                                <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Select Date
                                </label>

                                <input type="date" id="date" name="date" value="{{ $filters['date'] ?? '' }}"
                                    class="w-full rounded-lg border-2 border-[#849753] bg-white px-4 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">

                            </div>

                            {{-- CUSTOM DATE RANGE --}}
                            <div id="rangeFilter" class="{{ $mode !== 'range' ? 'hidden' : '' }} flex-1 min-w-0">

                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Select Date Range
                                </label>

                                <div class="grid grid-cols-2 gap-3">

                                    <div>
                                        <label for="range_start_date" class="block text-xs text-gray-500 mb-1">
                                            Start Date
                                        </label>

                                        <input type="date" id="range_start_date" name="start_date"
                                            value="{{ $filters['start_date'] ?? '' }}"
                                            class="w-full rounded-lg border-2 border-[#849753] px-3 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                    </div>

                                    <div>
                                        <label for="range_end_date" class="block text-xs text-gray-500 mb-1">
                                            End Date
                                        </label>

                                        <input type="date" id="range_end_date" name="end_date"
                                            value="{{ $filters['end_date'] ?? '' }}"
                                            class="w-full rounded-lg border-2 border-[#849753] px-3 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                    </div>

                                </div>

                            </div>

                            {{-- COMPARISON --}}
                            <div id="comparisonFilter" class="{{ $mode !== 'compare' ? 'hidden' : '' }} flex-1 min-w-0">

                                <div class="grid grid-cols-1 2xl:grid-cols-2 gap-4">

                                    {{-- FIRST PERIOD --}}
                                    <div class="rounded-xl bg-[#849753]/5 border-2 border-[#849753] p-3">

                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#849753]"></span>

                                            <p class="text-sm font-semibold text-gray-700">
                                                First Period
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">

                                            <div>
                                                <label for="compare_primary_start" class="block text-xs text-gray-500 mb-1">
                                                    Start Date
                                                </label>

                                                <input type="date" id="compare_primary_start" name="start_date"
                                                    value="{{ $filters['start_date'] ?? '' }}"
                                                    class="w-full min-w-0 rounded-lg border-2 border-[#849753] px-2 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                            </div>

                                            <div>
                                                <label for="compare_primary_end" class="block text-xs text-gray-500 mb-1">
                                                    End Date
                                                </label>

                                                <input type="date" id="compare_primary_end" name="end_date"
                                                    value="{{ $filters['end_date'] ?? '' }}"
                                                    class="w-full min-w-0 rounded-lg border-2 border-[#849753] px-2 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                            </div>

                                        </div>

                                    </div>

                                    {{-- SECOND PERIOD --}}
                                    <div class="rounded-xl bg-[#6F4E37]/5 border-2 border-[#849753] p-3">

                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#6F4E37]"></span>

                                            <p class="text-sm font-semibold text-gray-700">
                                                Second Period
                                            </p>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">

                                            <div>
                                                <label for="compare_secondary_start"
                                                    class="block text-xs text-gray-500 mb-1">
                                                    Start Date
                                                </label>

                                                <input type="date" id="compare_secondary_start"
                                                    name="compare_start_date"
                                                    value="{{ $filters['compare_start_date'] ?? '' }}"
                                                    class="w-full min-w-0 rounded-lg border-2 border-[#849753] px-2 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                            </div>

                                            <div>
                                                <label for="compare_secondary_end"
                                                    class="block text-xs text-gray-500 mb-1">
                                                    End Date
                                                </label>

                                                <input type="date" id="compare_secondary_end" name="compare_end_date"
                                                    value="{{ $filters['compare_end_date'] ?? '' }}"
                                                    class="w-full min-w-0 rounded-lg border-2 border-[#849753] px-2 py-2.5 text-sm focus:border-[#6F4E37] focus:ring-[#6F4E37]">
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            {{-- FILTER BUTTONS --}}
                            <div class="flex items-center gap-2 xl:shrink-0 xl:pb-0">

                                <a href="{{ route('admin.reports') }}"
                                    class="flex-1 xl:flex-none px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold text-center hover:bg-gray-50 transition">

                                    Reset

                                </a>

                                <button type="submit"
                                    class="flex-1 xl:flex-none px-6 py-2.5 rounded-lg bg-[#849753] text-white text-sm font-semibold hover:bg-[#718443] transition whitespace-nowrap">

                                    Apply Filters

                                </button>

                            </div>

                        </div>

                    </form>

                </div>




                {{-- ========================================================= --}}
                {{-- STAT CARDS --}}
                {{-- ========================================================= --}}

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                    {{-- TOTAL REVENUE --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border-4 border-[#849753] text-center">

                        <p class="text-sm font-medium text-gray-500 mb-4">
                            Total Revenue
                        </p>

                        @if ($mode === 'compare')
                            <div class="space-y-4">

                                <div>
                                    <p class="text-xs text-[#849753] font-semibold mb-1">
                                        First Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        ₱{{ number_format($totalRevenue, 2) }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-100 pt-3">
                                    <p class="text-xs text-[#6F4E37] font-semibold mb-1">
                                        Second Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        ₱{{ number_format($comparisonTotalRevenue, 2) }}
                                    </p>
                                </div>

                            </div>
                        @else
                            <p class="text-2xl font-bold text-gray-800">
                                ₱{{ number_format($totalRevenue, 2) }}
                            </p>
                        @endif

                    </div>


                    {{-- TOTAL APPOINTMENTS --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border-4 border-[#849753] text-center">

                        <p class="text-sm font-medium text-gray-500 mb-4">
                            Total Complete Appointments
                        </p>

                        @if ($mode === 'compare')
                            <div class="space-y-4">

                                <div>
                                    <p class="text-xs text-[#849753] font-semibold mb-1">
                                        First Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        {{ number_format($totalAppointments) }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-100 pt-3">
                                    <p class="text-xs text-[#6F4E37] font-semibold mb-1">
                                        Second Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        {{ number_format($comparisonTotalAppointments) }}
                                    </p>
                                </div>

                            </div>
                        @else
                            <p class="text-2xl font-bold text-gray-800">
                                {{ number_format($totalAppointments) }}
                            </p>
                        @endif

                    </div>


                    {{-- PEAK HOUR --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border-4 border-[#849753] text-center">

                        <p class="text-sm font-medium text-gray-500 mb-4">
                            Top Peak Hour
                        </p>

                        @if ($mode === 'compare')
                            <div class="space-y-4">

                                <div>
                                    <p class="text-xs text-[#849753] font-semibold mb-1">
                                        First Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $primaryPeakHourLabel }}
                                    </p>
                                </div>

                                <div class="border-t border-gray-100 pt-3">
                                    <p class="text-xs text-[#6F4E37] font-semibold mb-1">
                                        Second Period
                                    </p>

                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $comparisonPeakHourLabel }}
                                    </p>
                                </div>

                            </div>
                        @else
                            <p class="text-2xl font-bold text-gray-800">
                                {{ $primaryPeakHourLabel }}
                            </p>
                        @endif

                    </div>


                    {{-- REPORT PERIOD --}}
                    <div class="bg-white rounded-2xl shadow-sm p-6 border-4 border-[#849753] text-center">

                        <p class="text-sm font-medium text-gray-500 mb-4">
                            Report Period
                        </p>

                        <p class="text-lg font-bold text-gray-800 wrap-break-word">
                            {{ $periodLabel }}
                        </p>

                    </div>

                </div>



                {{-- ========================================================= --}}
                {{-- REVENUE TREND --}}
                {{-- ========================================================= --}}

                <div class="bg-white rounded-2xl shadow-sm border-4 border-[#849753] p-6 mb-8">

                    <div class="mb-6">

                        <h2 class="text-xl font-bold text-gray-800">
                            Revenue Trend
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            @if ($mode === 'compare')
                                Comparing revenue between two selected periods.
                            @else
                                Revenue generated during {{ $periodLabel }}
                            @endif

                        </p>

                    </div>

                    <div class="relative h-80">

                        <canvas id="revenueTrendChart"></canvas>

                    </div>

                </div>



                {{-- ========================================================= --}}
                {{-- SERVICE DISTRIBUTION AND BREAKDOWN --}}
                {{-- ========================================================= --}}

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

                    {{-- SERVICE DISTRIBUTION --}}
                    <div class="bg-white rounded-2xl shadow-sm border-4 border-[#849753] p-6">

                        <div class="mb-6">

                            <h2 class="text-xl font-bold text-gray-800">
                                Service Distribution
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                @if ($mode === 'compare')
                                    Compare service bookings between both periods.
                                @else
                                    Appointment distribution by service.
                                @endif
                            </p>

                        </div>

                        <div class="relative h-80">

                            <canvas id="serviceDistributionChart"></canvas>


                        </div>

                    </div>


                    {{-- SERVICE BREAKDOWN --}}
                    <div class="bg-white rounded-2xl shadow-sm border-4 border-[#849753] p-6">

                        <div class="mb-6">

                            <h2 class="text-xl font-bold text-gray-800">
                                Service Breakdown
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                @if ($mode === 'compare')
                                    Service booking totals for both periods.
                                @else
                                    Detailed service statistics.
                                @endif
                            </p>

                        </div>

                        @if ($mode === 'compare')


                            <div class="max-h-96 overflow-auto pr-2">


                                <table class="w-full text-sm text-left">

                                    <thead class="text-xs uppercase text-gray-500 border-b border-gray-200">

                                        <tr>
                                            <th class="py-3 pr-3">Service</th>

                                            <th class="py-3 px-3 text-center">
                                                <span class="text-[#849753]">First</span>
                                            </th>

                                            <th class="py-3 pl-3 text-center">
                                                <span class="text-[#6F4E37]">Second</span>
                                            </th>
                                        </tr>

                                    </thead>

                                    <tbody class="divide-y divide-gray-100">

                                        @forelse ($serviceComparison as $service)
                                            <tr>

                                                <td class="py-4 pr-3">

                                                    {{-- SERVICE NAME --}}
                                                    <p class="font-semibold text-gray-800">
                                                        {{ $service->service_name }}
                                                    </p>

                                                    {{-- SERVICE DESCRIPTION --}}
                                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                                        {{ $service->description ?? 'No description available.' }}
                                                    </p>

                                                    {{-- SERVICE DURATION --}}
                                                    <p class="text-xs text-gray-400 mt-2">
                                                        Duration: {{ $service->duration_minutes }} minutes
                                                    </p>

                                                </td>

                                                <td class="py-4 px-3 text-center font-semibold text-gray-700">
                                                    {{ number_format($service->primary_total) }}
                                                </td>

                                                <td class="py-4 pl-3 text-center font-semibold text-gray-700">
                                                    {{ number_format($service->comparison_total) }}
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="3" class="py-10 text-center text-gray-500">
                                                    No service data available for these periods.
                                                </td>
                                            </tr>
                                        @endforelse

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                                @forelse ($serviceDistribution as $service)
                                    <div class="border border-gray-100 rounded-xl p-4">

                                        <div class="flex items-start justify-between gap-4">

                                            <div class="min-w-0">

                                                <h3 class="font-semibold text-gray-800">
                                                    {{ $service->service_name }}
                                                </h3>

                                                @if ($service->description)
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        {{ $service->description }}
                                                    </p>
                                                @endif

                                                <p class="text-xs text-gray-400 mt-2">
                                                    Duration: {{ $service->duration_minutes }} minutes
                                                </p>

                                            </div>

                                            <div class="text-right shrink-0">

                                                <p class="text-xl font-bold text-gray-800">
                                                    {{ number_format($service->total) }}
                                                </p>

                                                <p class="text-xs text-gray-500">
                                                    Bookings
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div class="text-center py-12 text-gray-500">
                                        No service data available for this period.
                                    </div>
                                @endforelse

                            </div>

                        @endif

                    </div>

                </div>




                {{-- ========================================================= --}}
                {{-- PEAK HOURS --}}
                {{-- ========================================================= --}}

                <div class="bg-white rounded-2xl shadow-sm border-4 border-[#849753] p-6">

                    <div class="mb-6">

                        <h2 class="text-xl font-bold text-gray-800">
                            Peak Hours
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            @if ($mode === 'compare')
                                Compare appointment activity by hour between both periods.
                            @else
                                Number of appointments by hour.
                            @endif

                        </p>

                    </div>

                    <div class="relative h-80">

                        <canvas id="peakHoursChart"></canvas>

                    </div>

                </div>


            </div>

        </div>

    @endsection


    {{-- ============================================================= --}}
    {{-- CHART SCRIPTS --}}
    {{-- ============================================================= --}}


    @push('scripts')
        <script>
            (function() {

                let revenueChart = null;
                let serviceChart = null;
                let peakHoursChart = null;

                /*
                |--------------------------------------------------------------------------
                | REPORT FILTER VISIBILITY
                |--------------------------------------------------------------------------
                */

                function toggleReportFilters() {

                    const modeElement = document.getElementById('mode');

                    if (!modeElement) return;

                    const mode = modeElement.value;

                    const filters = {
                        period: document.getElementById('periodFilter'),
                        single: document.getElementById('singleDateFilter'),
                        range: document.getElementById('rangeFilter'),
                        compare: document.getElementById('comparisonFilter')
                    };

                    Object.entries(filters).forEach(([key, element]) => {

                        if (!element) return;

                        const active = key === mode;

                        element.classList.toggle('hidden', !active);

                        element.querySelectorAll('input, select').forEach(input => {
                            input.disabled = !active;
                        });

                    });

                }

                /*
                |--------------------------------------------------------------------------
                | INITIALIZE REPORTS CHARTS
                |--------------------------------------------------------------------------
                */

                function initializeReportsCharts() {

                    toggleReportFilters();

                    const modeElement = document.getElementById('mode');

                    if (modeElement && !modeElement.dataset.listenerAttached) {

                        modeElement.addEventListener('change', toggleReportFilters);

                        modeElement.dataset.listenerAttached = 'true';

                    }

                    if (typeof window.Chart === 'undefined') {

                        console.error('Chart.js is not loaded.');

                        return;

                    }

                    const revenueCanvas = document.getElementById('revenueTrendChart');
                    const serviceCanvas = document.getElementById('serviceDistributionChart');
                    const peakCanvas = document.getElementById('peakHoursChart');

                    if (!revenueCanvas || !serviceCanvas || !peakCanvas) {
                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | DESTROY EXISTING CHARTS
                    |--------------------------------------------------------------------------
                    */

                    [revenueCanvas, serviceCanvas, peakCanvas].forEach(canvas => {

                        const existingChart = Chart.getChart(canvas);

                        if (existingChart) {
                            existingChart.destroy();
                        }

                    });

                    /*
                    |--------------------------------------------------------------------------
                    | LARAVEL DATA
                    |--------------------------------------------------------------------------
                    */

                    const isComparison = @json($mode === 'compare');

                    const revenueTrend = @json($revenueTrend);

                    const peakHours = @json($peakHours);

                    const serviceDistribution = @json($serviceDistribution);

                    const serviceComparison = @json($serviceComparison);

                    const peakHoursComparison = @json($peakHoursComparison);

                    /*
                    |--------------------------------------------------------------------------
                    | REVENUE TREND
                    |--------------------------------------------------------------------------
                    */

                    revenueChart = new Chart(revenueCanvas, {

                        type: 'line',

                        data: {

                            labels: revenueTrend.labels,

                            datasets: [

                                {
                                    label: revenueTrend.primaryLabel || 'First Period',

                                    data: revenueTrend.values,

                                    borderColor: '#849753',

                                    backgroundColor: 'rgba(132, 151, 83, 0.15)',

                                    borderWidth: 3,

                                    pointRadius: 4,

                                    pointHoverRadius: 6,

                                    tension: 0.3,

                                    fill: true,

                                    spanGaps: false
                                },

                                ...(revenueTrend.isComparison ? [{

                                    label: revenueTrend.comparisonLabel || 'Second Period',

                                    data: revenueTrend.comparisonValues,

                                    borderColor: '#6F4E37',

                                    backgroundColor: 'rgba(111, 78, 55, 0.10)',

                                    borderWidth: 3,

                                    pointRadius: 4,

                                    pointHoverRadius: 6,

                                    tension: 0.3,

                                    fill: false,

                                    spanGaps: false

                                }] : [])

                            ]

                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: false,

                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },

                            plugins: {

                                legend: {
                                    display: true,
                                    position: 'top'
                                },

                                tooltip: {

                                    callbacks: {

                                        label: function(context) {

                                            const value = Number(context.raw ?? 0);

                                            return context.dataset.label + ': ₱' +
                                                value.toLocaleString('en-PH', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                });

                                        }

                                    }

                                }

                            },

                            scales: {

                                y: {

                                    beginAtZero: true,

                                    ticks: {

                                        callback: function(value) {

                                            return '₱' + Number(value).toLocaleString('en-PH');

                                        }

                                    }

                                }

                            }

                        }

                    });

                    /*
                    |--------------------------------------------------------------------------
                    | SERVICE DISTRIBUTION
                    |--------------------------------------------------------------------------
                    */

                    const serviceLabels = isComparison ?
                        serviceComparison.map(item =>
                            `${item.service_name} - ${item.description || 'No description available'} (${item.duration_minutes || 0} minutes)`
                        ) :
                        serviceDistribution.map(item =>
                            `${item.service_name} - ${item.description || 'No description available'} (${item.duration_minutes || 0} minutes)`
                        );

                    const serviceDatasets = isComparison

                        ?
                        [

                            {

                                label: 'First Period',

                                data: serviceComparison.map(item => item.primary_total),

                                backgroundColor: '#849753',

                                borderRadius: 5

                            },

                            {

                                label: 'Second Period',

                                data: serviceComparison.map(item => item.comparison_total),

                                backgroundColor: '#6F4E37',

                                borderRadius: 5

                            }

                        ]

                        :
                        [

                            {

                                label: 'Bookings',

                                data: serviceDistribution.map(item => item.total),

                                backgroundColor: [

                                    '#FF6384',
                                    '#36A2EB',
                                    '#FFCE56',
                                    '#4BC0C0',
                                    '#9966FF',
                                    '#FF9F40',
                                    '#8AC926',
                                    '#1982C4',
                                    '#F15BB5',
                                    '#00BBF9',
                                    '#9B5DE5',
                                    '#00F5D4'

                                ],

                                borderWidth: 2,

                                borderColor: '#ffffff'

                            }

                        ];

                    serviceChart = new Chart(serviceCanvas, {

                        type: isComparison ? 'bar' : 'pie',

                        data: {

                            labels: serviceLabels,

                            datasets: serviceDatasets

                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: false,

                            ...(isComparison ? {

                                indexAxis: 'y',

                                scales: {

                                    x: {
                                        beginAtZero: true,
                                        ticks: {
                                            precision: 0
                                        }
                                    },

                                    y: {
                                        ticks: {
                                            autoSkip: false
                                        }
                                    }

                                }

                            } : {}),

                            plugins: {

                                legend: {
                                    position: 'bottom'
                                },

                                tooltip: {

                                    callbacks: {

                                        title: function(context) {

                                            if (isComparison) {
                                                return context[0].label;
                                            }

                                            const service = serviceDistribution[context[0].dataIndex];

                                            return service.service_name;

                                        },

                                        label: function(context) {

                                            const value = Number(context.raw || 0);

                                            if (isComparison) {

                                                return context.dataset.label + ': ' +
                                                    value.toLocaleString('en-PH') +
                                                    ' bookings';

                                            }

                                            const total = context.dataset.data.reduce(
                                                (sum, current) => sum + Number(current),
                                                0
                                            );

                                            const percentage = total > 0 ?
                                                (value / total * 100).toFixed(1) :
                                                0;

                                            return 'Bookings: ' +
                                                value.toLocaleString('en-PH') +
                                                ' (' + percentage + '%)';

                                        },


                                        afterLabel: function(context) {

                                            const service = isComparison ?
                                                serviceComparison[context.dataIndex] :
                                                serviceDistribution[context.dataIndex];

                                            if (!service) {
                                                return [];
                                            }

                                            return [
                                                'Description: ' + (service.description ||
                                                    'No description available'),
                                                'Duration: ' + (service.duration_minutes || 0) + ' minutes'
                                            ];

                                        }


                                    }

                                }

                            }

                        }

                    });

                    /*
                    |--------------------------------------------------------------------------
                    | PEAK HOURS
                    |--------------------------------------------------------------------------
                    */

                    const peakLabels = isComparison

                        ?
                        peakHoursComparison.labels

                        :
                        peakHours.map(item => item.hour);

                    const peakDatasets = isComparison

                        ?
                        [

                            {

                                label: 'First Period',

                                data: peakHoursComparison.values,

                                backgroundColor: '#849753',

                                borderRadius: 5

                            },

                            {

                                label: 'Second Period',

                                data: peakHoursComparison.comparisonValues,

                                backgroundColor: '#6F4E37',

                                borderRadius: 5

                            }

                        ]

                        :
                        [

                            {

                                label: 'Bookings',

                                data: peakHours.map(item => item.total),

                                backgroundColor: '#6F4E37',

                                borderRadius: 6,

                                borderSkipped: false

                            }

                        ];

                    peakHoursChart = new Chart(peakCanvas, {

                        type: 'bar',

                        data: {

                            labels: peakLabels,

                            datasets: peakDatasets

                        },

                        options: {

                            responsive: true,

                            maintainAspectRatio: false,

                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },

                            plugins: {

                                legend: {
                                    display: true,
                                    position: 'top'
                                }

                            },

                            scales: {

                                y: {

                                    beginAtZero: true,

                                    ticks: {
                                        precision: 0
                                    }

                                }

                            }

                        }

                    });

                    console.log('REPORTS CHARTS INITIALIZED SUCCESSFULLY');

                }

                /*
                |--------------------------------------------------------------------------
                | EVENT LISTENERS
                |--------------------------------------------------------------------------
                */

                if (document.readyState === 'loading') {

                    document.addEventListener(
                        'DOMContentLoaded',
                        initializeReportsCharts, {
                            once: true
                        }
                    );

                } else {

                    initializeReportsCharts();

                }

                document.addEventListener(
                    'livewire:navigated',
                    initializeReportsCharts
                );

            })();
        </script>
    @endpush
