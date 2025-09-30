<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ScreeningResult;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\JobRequisitionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HrStaffDashboardController extends Controller
{
    public function index()
    {
        $hrStaffId = Auth::id();

        // Recent activities
        $recentScreenings = ScreeningResult::with(['application.applicant', 'application.job'])
            ->where('hr_staff_id', $hrStaffId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentInterviews = Interview::with(['application.applicant', 'application.job'])
            ->where('interviewer_id', $hrStaffId)
            ->orderBy('scheduled_at', 'desc')
            ->limit(5)
            ->get();

        $recentRequests = JobRequisitionRequest::where('hr_staff_id', $hrStaffId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Statistics
        $stats = [
            'pending_screenings' => Application::where(function ($query) use ($hrStaffId) {
                $query->where('assigned_to', $hrStaffId)
                    ->orWhere(function ($subQuery) use ($hrStaffId) {
                        $subQuery->where('status', 'pending')
                            ->whereDoesntHave('screeningResults', function ($q) use ($hrStaffId) {
                                $q->where('hr_staff_id', $hrStaffId);
                            });
                    });
            })->count(),
            'screened_today' => ScreeningResult::where('hr_staff_id', $hrStaffId)
                ->whereDate('created_at', Carbon::today())->count(),
            'interviews_today' => Interview::where('interviewer_id', $hrStaffId)
                ->whereDate('scheduled_at', Carbon::today())->count(),
            'pending_requests' => JobRequisitionRequest::where('hr_staff_id', $hrStaffId)
                ->where('status', 'pending')->count(),
            'forwarded_to_admin' => ScreeningResult::where('hr_staff_id', $hrStaffId)
                ->where('forwarded_to_admin', true)->count(),
            'completed_feedback' => InterviewFeedback::where('hr_staff_id', $hrStaffId)->count()
        ];

        // Charts data
        $weeklyScreenings = ScreeningResult::where('hr_staff_id', $hrStaffId)
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->get();

        $screeningResults = ScreeningResult::where('hr_staff_id', $hrStaffId)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return view('hr-staff.dashboard', compact(
            'recentScreenings',
            'recentInterviews',
            'recentRequests',
            'stats',
            'weeklyScreenings',
            'screeningResults'
        ));
    }
}


