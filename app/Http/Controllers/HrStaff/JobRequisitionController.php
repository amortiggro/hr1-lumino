<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobRequisitionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JobRequisitionController extends Controller
{
    public function index()
    {
        $myRequests = JobRequisitionRequest::where('hr_staff_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $availableJobs = Job::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'my_requests' => JobRequisitionRequest::where('hr_staff_id', Auth::id())->count(),
            'pending_approval' => JobRequisitionRequest::where('hr_staff_id', Auth::id())
                ->where('status', 'pending')->count(),
            'approved_requests' => JobRequisitionRequest::where('hr_staff_id', Auth::id())
                ->where('status', 'approved')->count(),
            'available_positions' => Job::where('status', 'active')->count()
        ];

        return view('hr-staff.job-requisition.index', compact('myRequests', 'availableJobs', 'stats'));
    }

    public function create()
    {
        return view('hr-staff.job-requisition.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'number_of_positions' => 'required|integer|min:1|max:10',
            'position_type' => 'required|in:full-time,part-time,contract,internship,temporary',
            'urgency' => 'required|in:low,medium,high,critical',
            'deadline' => 'required|date|after:today',
            'job_description' => 'required|string|max:3000',
            'requirements' => 'required|string|max:2000',
            'preferred_qualifications' => 'nullable|string|max:2000',
            'skills_required' => 'nullable|string|max:2000',
            'justification' => 'required|string|max:2000',
            'experience_level' => 'nullable|in:entry,mid,senior,lead,manager',
            'remote_allowed' => 'nullable|in:0,1,2',
            'benefits' => 'nullable|string|max:2000'
        ]);

        JobRequisitionRequest::create([
            'hr_staff_id' => Auth::id(),
            'title' => $request->title,
            'department' => $request->department,
            'location' => $request->location,
            'number_of_positions' => $request->number_of_positions,
            'position_type' => $request->position_type,
            'urgency' => $request->urgency,
            'deadline' => $request->deadline,
            'job_description' => $request->job_description,
            'requirements' => $request->requirements,
            'preferred_qualifications' => $request->preferred_qualifications,
            'skills_required' => $request->skills_required,
            'justification' => $request->justification,
            'experience_level' => $request->experience_level,
            'remote_allowed' => $request->remote_allowed,
            'benefits' => $request->benefits,
            'status' => 'pending',
            'submitted_at' => Carbon::now()
        ]);

        return redirect()->route('hr-staff.job-requisition.index')
            ->with('success', 'Job requisition request submitted successfully!');
    }

    public function show(JobRequisitionRequest $request)
    {
        return view('hr-staff.job-requisition.show', compact('request'));
    }

    public function edit(JobRequisitionRequest $request)
    {
        if ($request->hr_staff_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only edit your own requests.');
        }

        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'You can only edit pending requests.');
        }

        return view('hr-staff.job-requisition.edit', compact('request'));
    }

    public function update(Request $request, JobRequisitionRequest $jobRequest)
    {
        if ($jobRequest->hr_staff_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only update your own requests.');
        }

        if ($jobRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'You can only update pending requests.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'number_of_positions' => 'required|integer|min:1|max:10',
            'position_type' => 'required|in:full-time,part-time,contract,internship,temporary',
            'urgency' => 'required|in:low,medium,high,critical',
            'salary_min' => 'required|numeric|min:0',
            'salary_max' => 'required|numeric|min:0',
            'budget_range' => 'nullable|numeric|min:0',
            'deadline' => 'required|date|after:today',
            'job_description' => 'required|string|max:3000',
            'requirements' => 'required|string|max:2000',
            'preferred_qualifications' => 'nullable|string|max:2000',
            'skills_required' => 'nullable|string|max:2000',
            'justification' => 'required|string|max:2000',
            'experience_level' => 'nullable|in:entry,mid,senior,lead,manager',
            'remote_allowed' => 'nullable|in:0,1,2',
            'benefits' => 'nullable|string|max:2000'
        ]);

        // Validate salary range
        if ($request->salary_min >= $request->salary_max) {
            return redirect()->back()
                ->withErrors(['salary_max' => 'Maximum salary must be greater than minimum salary'])
                ->withInput();
        }

        $jobRequest->update([
            'title' => $request->title,
            'department' => $request->department,
            'location' => $request->location,
            'number_of_positions' => $request->number_of_positions,
            'position_type' => $request->position_type,
            'urgency' => $request->urgency,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'budget_range' => $request->budget_range,
            'deadline' => $request->deadline,
            'job_description' => $request->job_description,
            'requirements' => $request->requirements,
            'preferred_qualifications' => $request->preferred_qualifications,
            'skills_required' => $request->skills_required,
            'justification' => $request->justification,
            'experience_level' => $request->experience_level,
            'remote_allowed' => $request->remote_allowed,
            'benefits' => $request->benefits
        ]);

        return redirect()->route('hr-staff.job-requisition.show', $jobRequest)
            ->with('success', 'Job requisition request updated successfully!');
    }

    public function destroy(JobRequisitionRequest $request)
    {
        if ($request->hr_staff_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only delete your own requests.');
        }

        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'You can only delete pending requests.');
        }

        $request->delete();

        return redirect()->route('hr-staff.job-requisition.index')
            ->with('success', 'Job requisition request deleted successfully!');
    }

    public function showJob(Job $job)
    {
        return view('hr-staff.job-requisition.show-job', compact('job'));
    }

    public function createJobPosting()
    {
        return view('hr-staff.job-requisition.create-posting');
    }

    public function storeJobPosting(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'description' => 'required|string|max:3000',
            'requirements' => 'required|string|max:2000',
            'salary_range' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'employment_type' => 'required|in:full-time,part-time,contract,internship'
        ]);

        Job::create([
            'title' => $request->title,
            'department' => $request->department,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'salary_range' => $request->salary_range,
            'location' => $request->location,
            'employment_type' => $request->employment_type,
            'status' => 'pending_approval',
            'posted_by' => Auth::id(),
            'posted_at' => Carbon::now()
        ]);

        return redirect()->route('hr-staff.job-requisition.index')
            ->with('success', 'Job posting created successfully! Pending Admin approval.');
    }
}
