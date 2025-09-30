<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\Interview;
use App\Models\ScreeningResult;
use App\Models\InterviewSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_screenings' => Application::where('status', 'pending')
                ->whereDoesntHave('screeningResults', function ($query) {
                    $query->where('hr_staff_id', auth()->id());
                })->count(),
            'screened_today' => ScreeningResult::where('hr_staff_id', auth()->id())
                ->whereDate('created_at', Carbon::today())->count(),
            'interviews_today' => InterviewSchedule::where('interviewer_id', auth()->id())
                ->whereDate('scheduled_at', Carbon::today())->count(),
            'forwarded_to_admin' => ScreeningResult::where('hr_staff_id', auth()->id())
                ->where('forwarded_to_admin', true)->count(),
            'my_jobs' => Job::where('posted_by', auth()->id())->count(),
            'active_jobs' => Job::where('posted_by', auth()->id())->where('status', 'active')->count(),
            'applications_reviewed' => Application::where('reviewed_by', auth()->id())->count(),
            'pending_reviews' => Application::where('status', 'pending')->count(),
            'my_interviews' => Interview::where('interviewer_id', auth()->id())->upcoming()->count(),
        ];

        $my_jobs = Job::where('posted_by', auth()->id())
            ->withCount('applications')
            ->latest()
            ->limit(5)
            ->get();

        $pending_applications = Application::where('status', 'pending')
            ->with(['job', 'applicant'])
            ->latest()
            ->limit(10)
            ->get();

        $my_interviews = Interview::where('interviewer_id', auth()->id())
            ->upcoming()
            ->with(['application.job', 'application.applicant'])
            ->limit(5)
            ->get();

        $recentScreenings = ScreeningResult::where('hr_staff_id', auth()->id())
            ->with(['application.applicant', 'application.job'])
            ->latest()
            ->limit(10)
            ->get();

        $recentInterviews = Interview::where('interviewer_id', auth()->id())
            ->with(['application.applicant', 'application.job'])
            ->latest()
            ->limit(10)
            ->get();

        // Weekly screening data for chart
        $weeklyScreenings = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = ScreeningResult::where('hr_staff_id', auth()->id())
                ->whereDate('created_at', $date)
                ->count();

            $weeklyScreenings->push([
                'date' => $date->format('M d'),
                'count' => $count
            ]);
        }

        // Screening results data for chart
        $screeningResults = collect([
            ['status' => 'Passed', 'count' => ScreeningResult::where('hr_staff_id', auth()->id())->where('status', 'pass')->count()],
            ['status' => 'Failed', 'count' => ScreeningResult::where('hr_staff_id', auth()->id())->where('status', 'fail')->count()],
            ['status' => 'Pending', 'count' => ScreeningResult::where('hr_staff_id', auth()->id())->where('status', 'pending')->count()]
        ]);

        return view('hr-staff.dashboard', compact(
            'stats',
            'my_jobs',
            'pending_applications',
            'my_interviews',
            'recentScreenings',
            'recentInterviews',
            'weeklyScreenings',
            'screeningResults'
        ));
    }
}


