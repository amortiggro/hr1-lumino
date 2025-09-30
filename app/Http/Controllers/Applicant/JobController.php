<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        $query = Job::active()->with('postedBy');

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Filter by employment type
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        // Filter by experience level
        if ($request->filled('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('requirements', 'like', "%{$search}%");
            });
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get applied job IDs for this applicant (only if logged in)
        $appliedJobIds = [];
        if ($applicant) {
            $appliedJobIds = $applicant->applications()->pluck('job_id')->toArray();
        }

        // Get filter options
        $departments = Job::distinct()->pluck('department')->filter();
        $locations = Job::distinct()->pluck('location')->filter();
        $employmentTypes = Job::distinct()->pluck('employment_type')->filter();
        $experienceLevels = Job::distinct()->pluck('experience_level')->filter();

        return view('applicant.jobs.index', compact(
            'jobs',
            'departments',
            'locations',
            'employmentTypes',
            'experienceLevels',
            'appliedJobIds'
        ));
    }

    public function show(Job $job)
    {
        $applicant = Auth::guard('applicant')->user();
        $hasApplied = false;

        // Only check if applicant is logged in
        if ($applicant) {
            $hasApplied = $applicant->applications()->where('job_id', $job->id)->exists();
        }

        return view('applicant.jobs.show', compact('job', 'hasApplied'));
    }

    public function apply(Request $request, Job $job)
    {
        $applicant = Auth::guard('applicant')->user();

        // Check if applicant is logged in
        if (!$applicant) {
            return redirect()->route('applicant.login')->with('error', 'Please log in to apply for this position.');
        }

        // Check if already applied
        if ($applicant->applications()->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already applied for this position.');
        }

        $request->validate([
            'cover_letter' => 'required|string|max:2000',
        ]);

        $applicationData = [
            'applicant_id' => $applicant->id,
            'job_id' => $job->id,
            'first_name' => $applicant->first_name ?? $applicant->name,
            'last_name' => $applicant->last_name ?? '',
            'email' => $applicant->email,
            'phone' => $applicant->phone,
            'position_applied' => $job->title,
            'source' => 'applicant_portal',
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
            'applied_at' => now(),
            'application_number' => 'APP-' . date('Y') . '-' . str_pad(Application::count() + 1, 6, '0', STR_PAD_LEFT),
        ];

        // Use profile resume if available
        if ($applicant->profile && $applicant->profile->resume) {
            $applicationData['resume_path'] = $applicant->profile->resume;
        }

        Application::create($applicationData);

        return redirect()->route('applicant.applications.index')->with('success', 'Application submitted successfully!');
    }
}
