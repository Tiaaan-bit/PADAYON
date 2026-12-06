<?php

namespace App\Exports\Admin;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReportExcelExport implements FromView
{
    public function __construct(protected array $reportData) {}

    public function view(): View
    {
        return view('admin.exports.reports-excel', $this->reportData);
    }
}
