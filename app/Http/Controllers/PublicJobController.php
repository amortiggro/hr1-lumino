<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class PublicJobController extends Controller
{
    public function index(Request $request)
    {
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

        // Get unique values for filters
        $departments = Job::active()->distinct()->pluck('department')->filter()->sort()->values();
        $locations = Job::active()->distinct()->pluck('location')->filter()->sort()->values();
        $employmentTypes = Job::active()->distinct()->pluck('employment_type')->filter()->sort()->values();
        $experienceLevels = Job::active()->distinct()->pluck('experience_level')->filter()->sort()->values();

        return view('public.jobs.index', compact(
            'jobs',
            'departments',
            'locations',
            'employmentTypes',
            'experienceLevels'
        ));
    }

    public function show(Job $job)
    {
        // Check if job is active
        if (!$job->isActive()) {
            abort(404);
        }

        return view('public.jobs.show', compact('job'));
    }
}
