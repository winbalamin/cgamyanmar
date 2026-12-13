<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('public.reports.index', [
            'reports' => AnnualReport::published()->get(),
        ]);
    }

    public function show(AnnualReport $report): View
    {
        abort_unless($report->is_published, 404);

        return view('public.reports.show', [
            'report' => $report,
            'others' => AnnualReport::published()->whereKeyNot($report->id)->limit(3)->get(),
        ]);
    }
}
