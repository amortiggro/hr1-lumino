<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\Interview;
use App\Models\JobRequisition;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Overall statistics
        $stats = [
            'total_jobs' => Job::count(),
            'active_jobs' => Job::where('status', 'active')->count(),
            'total_applications' => Application::count(),
            'pending_applications' => Application::where('status', 'pending')->count(),
            'shortlisted_applications' => Application::where('status', 'shortlisted')->count(),
            'total_interviews' => Interview::count(),
            'upcoming_interviews' => Interview::upcoming()->count(),
            'total_candidates' => User::where('role', 'applicant')->count(),
            'total_hr_staff' => User::where('role', 'hr_staff')->count(),
            'pending_requisitions' => JobRequisition::where('status', 'pending')->count(),
        ];

        // Recent activities
        $recent_jobs = Job::withCount('applications')
            ->latest()
            ->limit(5)
            ->get();

        $recent_applications = Application::with(['job', 'applicant'])
            ->latest()
            ->limit(10)
            ->get();

        $upcoming_interviews = Interview::upcoming()
            ->with(['application.job', 'application.applicant', 'interviewer'])
            ->limit(5)
            ->get();

        $pending_requisitions = JobRequisition::with('requester')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        // Monthly application trends - MySQL compatible with ONLY_FULL_GROUP_BY mode
        $monthly_applications = Application::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereRaw('YEAR(created_at) = ?', [date('Y')])
            ->groupByRaw('MONTH(created_at)')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Application status distribution
        $application_statuses = Application::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Job performance metrics - Fixed for MySQL ONLY_FULL_GROUP_BY mode
        $job_performance = Job::selectRaw('hr_jobs.id, hr_jobs.title, hr_jobs.department, hr_jobs.status, hr_jobs.created_at, COUNT(applications.id) as application_count')
            ->leftJoin('applications', 'hr_jobs.id', '=', 'applications.job_id')
            ->groupBy('hr_jobs.id', 'hr_jobs.title', 'hr_jobs.department', 'hr_jobs.status', 'hr_jobs.created_at')
            ->orderByDesc('application_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_jobs',
            'recent_applications',
            'upcoming_interviews',
            'pending_requisitions',
            'monthly_applications',
            'application_statuses',
            'job_performance'
        ));
    }
}
