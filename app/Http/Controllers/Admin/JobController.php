<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobRequisition;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('postedBy')->latest()->paginate(15);
        return view('admin.job-requisitions.index', compact('jobs'));
    }

    public function create()
    {
        $requisitions = JobRequisition::approved()->get();
        return view('admin.job-requisitions.create', compact('requisitions'));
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
            'requisition_id' => 'nullable|exists:job_requisitions,id'
        ]);

        $validated['posted_by'] = auth()->id();
        $validated['status'] = 'active';

        Job::create($validated);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job posted successfully!');
    }

    public function show(Job $job)
    {
        $job->load(['postedBy', 'applications.applicant']);
        return view('admin.job-requisitions.show', compact('job'));
    }

    public function showDetails(Job $job)
    {
        $job->load(['postedBy', 'applications.applicant']);

        // For admin/HR staff viewing, set hasApplied to false since they're not applicants
        $hasApplied = false;

        return view('applicant.jobs.show', compact('job', 'hasApplied'));
    }

    public function edit(Job $job)
    {
        $requisitions = JobRequisition::approved()->get();
        return view('admin.job-requisitions.edit', compact('job', 'requisitions'));
    }

    public function update(Request $request, Job $job)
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
            'status' => 'required|in:active,inactive,closed'
        ]);

        $job->update($validated);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job updated successfully!');
    }

    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')
            ->with('success', 'Job deleted successfully!');
    }
}




