<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        // Get applications for jobs posted by this HR staff
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        $applications = Application::whereIn('job_id', $jobIds)
            ->with(['job', 'applicant', 'reviewedBy'])
            ->recent()
            ->paginate(15);

        return view('hr-staff.applicants.index', compact('applications'));
    }

    public function show(Application $application)
    {
        // Ensure HR staff can only view applications for their jobs
        if ($application->job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this application.');
        }

        $application->load(['job', 'applicant', 'interviews.interviewer']);
        return view('hr-staff.applicants.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        // Ensure HR staff can only update applications for their jobs
        if ($application->job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this application.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,shortlisted,rejected,interviewed,offered,hired',
            'notes' => 'nullable|string',
        ]);

        $validated['reviewed_by'] = auth()->id();
        $validated['reviewed_at'] = now();

        $application->update($validated);

        return redirect()->route('hr-staff.applications.index')
            ->with('success', 'Application updated successfully!');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'status' => 'required|in:pending,shortlisted,rejected,interviewed,offered,hired',
        ]);

        // Get job IDs for jobs posted by this HR staff
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        Application::whereIn('id', $validated['application_ids'])
            ->whereIn('job_id', $jobIds)
            ->update([
                'status' => $validated['status'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

        return redirect()->route('hr-staff.applications.index')
            ->with('success', 'Applications updated successfully!');
    }

    // Additional missing methods
    public function applicants()
    {
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        $applications = Application::whereIn('job_id', $jobIds)
            ->with(['job', 'applicant'])
            ->recent()
            ->paginate(15);

        return view('hr-staff.applicants.index', compact('applications'));
    }

    public function screening()
    {
        return view('hr-staff.screening.index');
    }

    public function preBoarding()
    {
        return view('hr-staff.pre-boarding.index');
    }

    public function profileSettings()
    {
        return view('hr-staff.profile-settings');
    }
}
