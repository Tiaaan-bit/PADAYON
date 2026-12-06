<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportFilterRequest;
use App\Repositories\Admin\Report\ReportRepositoryInterface;
use App\Services\Admin\ReportPeriodService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\View\View;
use App\Exports\Admin\ReportExcelExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class AdminReportsController extends Controller
{
    public function reports(ReportFilterRequest $request, ReportRepositoryInterface $reports, ReportPeriodService $periodService): View
    {
        $mode = $request->mode();

        /*
        |--------------------------------------------------------------------------
        | PRIMARY DATE RANGE
        |--------------------------------------------------------------------------
        */

        if ($mode === 'single') {
            $date = Carbon::parse($request->validated('date'), 'Asia/Manila');

            $start = $date->copy()->startOfDay();
            $end = $date->copy()->endOfDay();

            $periodLabel = $date->format('F d, Y');
        } elseif (in_array($mode, ['range', 'compare'], true)) {
            $start = Carbon::parse($request->validated('start_date'), 'Asia/Manila')->startOfDay();

            $end = Carbon::parse($request->validated('end_date'), 'Asia/Manila')->endOfDay();

            $periodLabel = $start->format('M d, Y') . ' - ' . $end->format('M d, Y');
        } else {
            $period = $request->period();

            [$start, $end] = $periodService->getRange($period);

            $periodLabel = $period->label();
        }

        /*
        |--------------------------------------------------------------------------
        | PRIMARY REPORT STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalRevenue = $reports->getTotalRevenue($start, $end);

        $totalAppointments = $reports->getTotalAppointments($start, $end);

        $peakHours = $reports->getPeakHours($start, $end);

        $serviceDistribution = $reports->getServiceDistribution($start, $end);

        /*
        |--------------------------------------------------------------------------
        | COMPARISON DEFAULT VALUES
        |--------------------------------------------------------------------------
        */

        $compareStart = null;
        $compareEnd = null;

        $comparisonTotalRevenue = null;
        $comparisonTotalAppointments = null;
        $comparisonPeakHours = collect();
        $comparisonServiceDistribution = collect();

        $serviceComparison = collect();

        $peakHoursComparison = [
            'labels' => [],
            'values' => [],
            'comparisonValues' => [],
        ];

        $primaryPeakHourLabel = $peakHours->sortByDesc('total')->first()->hour ?? 'N/A';

        $comparisonPeakHourLabel = 'N/A';

        /*
        |--------------------------------------------------------------------------
        | REVENUE TREND DEFAULT VALUES
        |--------------------------------------------------------------------------
        */

        $revenueTrend = [
            'labels' => [],
            'values' => [],
            'comparisonValues' => [],
            'primaryLabel' => $start->format('M d, Y') . ' - ' . $end->format('M d, Y'),
            'comparisonLabel' => null,
            'isComparison' => false,
        ];

        /*
        |--------------------------------------------------------------------------
        | COMPARE TWO PERIODS
        |--------------------------------------------------------------------------
        */

        if ($mode === 'compare') {
            $compareStart = Carbon::parse($request->validated('compare_start_date'), 'Asia/Manila')->startOfDay();

            $compareEnd = Carbon::parse($request->validated('compare_end_date'), 'Asia/Manila')->endOfDay();

            /*
            |--------------------------------------------------------------------------
            | SECOND PERIOD STATISTICS
            |--------------------------------------------------------------------------
            */

            $comparisonTotalRevenue = $reports->getTotalRevenue($compareStart, $compareEnd);

            $comparisonTotalAppointments = $reports->getTotalAppointments($compareStart, $compareEnd);

            $comparisonPeakHours = $reports->getPeakHours($compareStart, $compareEnd);

            $comparisonServiceDistribution = $reports->getServiceDistribution($compareStart, $compareEnd);

            /*
            |--------------------------------------------------------------------------
            | SERVICE COMPARISON
            |--------------------------------------------------------------------------
            */

            $primaryServices = $serviceDistribution->keyBy('id');

            $secondaryServices = $comparisonServiceDistribution->keyBy('id');

            $serviceIds = $primaryServices->keys()->merge($secondaryServices->keys())->unique();

            $serviceComparison = $serviceIds
                ->map(function ($id) use ($primaryServices, $secondaryServices) {
                    $primary = $primaryServices->get($id);

                    $secondary = $secondaryServices->get($id);

                    $service = $primary ?? $secondary;

                    return (object) [
                        'id' => $id,

                        'service_name' => $service->service_name,

                        'description' => $service->description,

                        'duration_minutes' => $service->duration_minutes,

                        'primary_total' => (int) ($primary->total ?? 0),

                        'comparison_total' => (int) ($secondary->total ?? 0),
                    ];
                })
                ->sortByDesc(function ($service) {
                    return max($service->primary_total, $service->comparison_total);
                })
                ->values();

            /*
            |--------------------------------------------------------------------------
            | PEAK HOURS COMPARISON
            |--------------------------------------------------------------------------
            */

            $primaryHours = $peakHours->keyBy('hour');

            $secondaryHours = $comparisonPeakHours->keyBy('hour');

            // Use all 24 hours so both periods share the same chart labels.

            for ($hour = 0; $hour < 24; $hour++) {
                $hourLabel = Carbon::createFromTime($hour, 0)->format('h:00 A');

                $primaryHour = $primaryHours->get($hourLabel);

                $secondaryHour = $secondaryHours->get($hourLabel);

                $peakHoursComparison['labels'][] = $hourLabel;

                $peakHoursComparison['values'][] = (int) ($primaryHour->total ?? 0);

                $peakHoursComparison['comparisonValues'][] = (int) ($secondaryHour->total ?? 0);
            }

            $comparisonPeakHourLabel = $comparisonPeakHours->sortByDesc('total')->first()->hour ?? 'N/A';

            /*
            |--------------------------------------------------------------------------
            | REVENUE TREND COMPARISON
            |--------------------------------------------------------------------------
            */

            $primaryMonthly = $reports->getMonthlyRevenue($start, $end);

            $comparisonMonthly = $reports->getMonthlyRevenue($compareStart, $compareEnd);

            $primaryMonth = $start->copy()->startOfMonth();

            $comparisonMonth = $compareStart->copy()->startOfMonth();

            $primaryMonthCount = (int) $primaryMonth->diffInMonths($end->copy()->startOfMonth()) + 1;

            $comparisonMonthCount = (int) $comparisonMonth->diffInMonths($compareEnd->copy()->startOfMonth()) + 1;

            $monthCount = max($primaryMonthCount, $comparisonMonthCount);

            for ($i = 0; $i < $monthCount; $i++) {
                $currentPrimaryMonth = $primaryMonth->copy()->addMonths($i);

                $currentComparisonMonth = $comparisonMonth->copy()->addMonths($i);

                $revenueTrend['labels'][] = $currentPrimaryMonth->format('M Y');

                $revenueTrend['values'][] = $i < $primaryMonthCount ? (float) ($primaryMonthly[$currentPrimaryMonth->format('Y-m')] ?? 0) : null;

                $revenueTrend['comparisonValues'][] = $i < $comparisonMonthCount ? (float) ($comparisonMonthly[$currentComparisonMonth->format('Y-m')] ?? 0) : null;
            }

            $revenueTrend['isComparison'] = true;

            $revenueTrend['primaryLabel'] = $start->format('M d, Y') . ' - ' . $end->format('M d, Y');

            $revenueTrend['comparisonLabel'] = $compareStart->format('M d, Y') . ' - ' . $compareEnd->format('M d, Y');

            $periodLabel = $start->format('M d, Y') . ' - ' . $end->format('M d, Y') . ' vs ' . $compareStart->format('M d, Y') . ' - ' . $compareEnd->format('M d, Y');
        } /*
        |--------------------------------------------------------------------------
        | NON-COMPARISON REVENUE TREND
        |--------------------------------------------------------------------------
        */ elseif ($start->diffInDays($end) > 90) {
            $monthlyRevenue = $reports->getMonthlyRevenue($start, $end);

            $month = $start->copy()->startOfMonth();

            $lastMonth = $end->copy()->startOfMonth();

            while ($month <= $lastMonth) {
                $key = $month->format('Y-m');

                $revenueTrend['labels'][] = $month->format('M Y');

                $revenueTrend['values'][] = (float) ($monthlyRevenue[$key] ?? 0);

                $month->addMonth();
            }
        } else {
            $dailyRevenue = $reports->getDailyRevenue($start, $end);

            $days = CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay());

            foreach ($days as $day) {
                $date = $day->format('Y-m-d');

                $revenueTrend['labels'][] = $day->format('M d');

                $revenueTrend['values'][] = (float) ($dailyRevenue[$date] ?? 0);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PERIOD OPTIONS
        |--------------------------------------------------------------------------
        */

        $periodOptions = collect(\App\Enums\Admin\Report\ReportPeriod::cases())
            ->mapWithKeys(
                fn($period) => [
                    $period->value => $period->label(),
                ],
            )
            ->all();

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.reports', [
            'mode' => $mode,

            'period' => $request->period()->value,

            'periodLabel' => $periodLabel,

            'periodOptions' => $periodOptions,

            // Primary period
            'totalRevenue' => $totalRevenue,

            'totalAppointments' => $totalAppointments,

            'peakHours' => $peakHours,

            'serviceDistribution' => $serviceDistribution,

            'primaryPeakHourLabel' => $primaryPeakHourLabel,

            // Comparison period
            'comparisonTotalRevenue' => $comparisonTotalRevenue,

            'comparisonTotalAppointments' => $comparisonTotalAppointments,

            'comparisonPeakHours' => $comparisonPeakHours,

            'comparisonServiceDistribution' => $comparisonServiceDistribution,

            'serviceComparison' => $serviceComparison,

            'comparisonPeakHourLabel' => $comparisonPeakHourLabel,

            // Comparison chart data
            'peakHoursComparison' => $peakHoursComparison,

            'revenueTrend' => $revenueTrend,

            // Filter values
            'filters' => $request->validated(),
        ]);
    }

    /*
|--------------------------------------------------------------------------
| EXPORT EXCEL REPORT
|--------------------------------------------------------------------------
*/

    public function exportExcel(ReportFilterRequest $request, ReportRepositoryInterface $reports, ReportPeriodService $periodService): BinaryFileResponse
    {
        // Reuse the existing report calculations.
        $data = $this->reports($request, $reports, $periodService)->getData();

        $filename = 'padayon-report-' . now('Asia/Manila')->format('Y-m-d-His') . '.xlsx';

        return Excel::download(new ReportExcelExport($data), $filename);
    }

    /*
|--------------------------------------------------------------------------
| EXPORT PDF REPORT
|--------------------------------------------------------------------------
*/

    public function exportPdf(ReportFilterRequest $request, ReportRepositoryInterface $reports, ReportPeriodService $periodService): Response
    {
        // Reuse the existing report calculations.
        $data = $this->reports($request, $reports, $periodService)->getData();

        $filename = 'padayon-report-' . now('Asia/Manila')->format('Y-m-d-His') . '.pdf';

        $pdf = Pdf::loadView('admin.exports.reports-pdf', $data);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
