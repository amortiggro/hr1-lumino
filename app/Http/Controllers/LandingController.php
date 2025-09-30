<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Get active job postings for the landing page
        $jobPostings = Job::with('applications')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        // Calculate statistics for the landing page
        $stats = [
            'total_postings' => Job::where('status', 'active')->count(),
            'total_applications' => Application::count(),
            'departments' => Job::where('status', 'active')->distinct('department')->count(),
            'locations' => Job::where('status', 'active')->distinct('location')->count(),
        ];

        return view('landing', compact('jobPostings', 'stats'));
    }
}
