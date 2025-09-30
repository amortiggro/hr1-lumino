<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\ApplicantOnboarding;
use App\Models\ApplicantTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        $stats = [
            'total_applications' => $applicant->applications()->count(),
            'pending_applications' => $applicant->applications()->where('status', 'pending')->count(),
            'active_applications' => $applicant->applications()->whereIn('status', ['screening', 'interview', 'pre_boarding'])->count(),
            'hired_applications' => $applicant->applications()->where('status', 'hired')->count(),
        ];

        $recentApplications = $applicant->applications()
            ->with('job')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $availableJobs = Job::active()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $onboardingProgress = ApplicantOnboarding::where('applicant_id', $applicant->id)
            ->where('status', 'in_progress')
            ->get();

        $trainingProgress = ApplicantTraining::where('applicant_id', $applicant->id)
            ->where('status', 'in_progress')
            ->get();

        return view('applicant.dashboard', compact(
            'applicant',
            'stats',
            'recentApplications',
            'availableJobs',
            'onboardingProgress',
            'trainingProgress'
        ));
    }
}


