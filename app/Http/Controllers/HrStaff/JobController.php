<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::where('posted_by', auth()->id())
            ->withCount('applications')
            ->latest()
            ->paginate(15);

        return view('hr-staff.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('hr-staff.jobs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_min' => 'required|numeric|min:0',
            'salary_max' => 'required|numeric|min:0|gte:salary_min',
            'employment_type' => 'required|in:full-time,part-time,contract,internship',
            'department' => 'required|string|max:255',
            'deadline' => 'required|date|after:today',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'skills_required' => 'nullable|string',
            'benefits' => 'nullable|string',
            'remote_allowed' => 'boolean',
        ]);

        $validated['posted_by'] = auth()->id();
        $validated['status'] = 'active';

        Job::create($validated);

        return redirect()->route('hr-staff.jobs.index')
            ->with('success', 'Job posted successfully!');
    }

    public function show(Job $job)
    {
        // Ensure HR staff can only view their own jobs
        if ($job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this job.');
        }

        $job->load(['applications.applicant']);
        return view('hr-staff.jobs.show', compact('job'));
    }

    public function edit(Job $job)
    {
        // Ensure HR staff can only edit their own jobs
        if ($job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this job.');
        }

        return view('hr-staff.jobs.edit', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        // Ensure HR staff can only update their own jobs
        if ($job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this job.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_min' => 'required|numeric|min:0',
            'salary_max' => 'required|numeric|min:0|gte:salary_min',
            'employment_type' => 'required|in:full-time,part-time,contract,internship',
            'department' => 'required|string|max:255',
            'deadline' => 'required|date|after:today',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'skills_required' => 'nullable|string',
            'benefits' => 'nullable|string',
            'remote_allowed' => 'boolean',
            'status' => 'required|in:active,inactive,closed'
        ]);

        $job->update($validated);

        return redirect()->route('hr-staff.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    public function destroy(Job $job)
    {
        // Ensure HR staff can only delete their own jobs
        if ($job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this job.');
        }

        $job->delete();
        return redirect()->route('hr-staff.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    public function requisitions()
    {
        return view('hr-staff.requisitions.index');
    }
}
