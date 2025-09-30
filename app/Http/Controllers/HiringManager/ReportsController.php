<?php

namespace App\Http\Controllers\HiringManager;

use App\Http\Controllers\Controller;
use App\Models\ApplicantReport;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $query = ApplicantReport::with(['application.applicant', 'application.job'])
            ->orderBy('submitted_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->paginate(15);
        return view('hiring-manager.reports.index', compact('reports'));
    }

    public function show(ApplicantReport $report)
    {
        $report->load(['application.applicant', 'application.job', 'hrStaff']);
        return view('hiring-manager.reports.show', compact('report'));
    }
}
