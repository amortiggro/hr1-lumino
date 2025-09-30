<?php

namespace App\Http\Controllers\HiringManager;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\JobRequisitionRequest;
use App\Models\JobSuggestion;
use App\Models\ApplicantReport;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'pending_requisitions' => JobRequisitionRequest::where('status', 'pending')->count(),
            'my_suggestions_pending' => JobSuggestion::where('hiring_manager_id', $user->id)->where('status', 'pending')->count(),
            'reports_count' => ApplicantReport::count(),
        ];

        $recentSuggestions = JobSuggestion::where('hiring_manager_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentReports = ApplicantReport::with(['application.applicant', 'application.job'])
            ->orderBy('submitted_at', 'desc')
            ->limit(5)
            ->get();

        return view('hiring-manager.dashboard', compact('stats', 'recentSuggestions', 'recentReports'));
    }
}
