<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    public function index()
    {
        // Get interviews for jobs posted by this HR staff or where they are the interviewer
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        $interviews = Interview::whereIn('job_id', $jobIds)
            ->orWhere('interviewer_id', auth()->id())
            ->with(['application.job', 'application.applicant', 'interviewer'])
            ->latest('scheduled_at')
            ->paginate(15);

        return view('hr-staff.interviews.index', compact('interviews'));
    }

    public function create()
    {
        // Get applications for jobs posted by this HR staff
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        $applications = Application::whereIn('job_id', $jobIds)
            ->whereIn('status', ['shortlisted', 'interviewed'])
            ->with(['job', 'applicant'])
            ->get();

        return view('hr-staff.interviews.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_at' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'type' => 'required|in:phone,video,in-person,panel',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'notes' => 'nullable|string',
        ]);

        $application = Application::findOrFail($validated['application_id']);

        // Ensure HR staff can only schedule interviews for their jobs
        if ($application->job->posted_by !== auth()->id()) {
            abort(403, 'Unauthorized access to this application.');
        }

        $validated['job_id'] = $application->job_id;
        $validated['interviewer_id'] = auth()->id();
        $validated['status'] = 'scheduled';

        Interview::create($validated);

        // Update application status
        $application->update(['status' => 'interviewed']);

        return redirect()->route('hr-staff.interviews.index')
            ->with('success', 'Interview scheduled successfully!');
    }

    public function show(Interview $interview)
    {
        // Ensure HR staff can only view interviews for their jobs or where they are the interviewer
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        if (!in_array($interview->job_id, $jobIds->toArray()) && $interview->interviewer_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this interview.');
        }

        $interview->load(['application.job', 'application.applicant', 'interviewer']);
        return view('hr-staff.interviews.show', compact('interview'));
    }

    public function update(Request $request, Interview $interview)
    {
        // Ensure HR staff can only update interviews for their jobs or where they are the interviewer
        $jobIds = Job::where('posted_by', auth()->id())->pluck('id');

        if (!in_array($interview->job_id, $jobIds->toArray()) && $interview->interviewer_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this interview.');
        }

        $validated = $request->validate([
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'type' => 'required|in:phone,video,in-person,panel',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled,rescheduled',
            'feedback' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'recommendation' => 'nullable|in:hire,no-hire,maybe',
        ]);

        $interview->update($validated);

        return redirect()->route('hr-staff.interviews.index')
            ->with('success', 'Interview updated successfully!');
    }

    public function schedule()
    {
        return view('hr-staff.schedule.index');
    }
}
