<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\Staff\StaffDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    public function __construct(protected StaffDashboardService $dashboardService) {}

    public function dashboard(Request $request): View
    {
        $period = $request->query('period', 'today');

        if (!in_array($period, ['today', 'week'], true)) {
            $period = 'today';
        }

        return view('staff.dashboard', $this->dashboardService->getDashboardData($period));
    }
}
