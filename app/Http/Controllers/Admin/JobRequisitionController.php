<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobRequisitionRequest;
use App\Models\Job;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JobRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        \Log::info('Job requisition index called', [
            'status_filter' => $status,
            'all_params' => $request->all()
        ]);

        $query = JobRequisitionRequest::with(['hrStaff', 'createdJob'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requisitions = $query->paginate(15);

        \Log::info('Filtered requisitions', [
            'status_filter' => $status,
            'count' => $requisitions->count(),
            'requisitions' => $requisitions->pluck('id', 'status')->toArray()
        ]);

        $stats = [
            'total_requests' => JobRequisitionRequest::count(),
            'pending_requests' => JobRequisitionRequest::where('status', 'pending')->count(),
            'approved_requests' => JobRequisitionRequest::where('status', 'approved')->count(),
            'rejected_requests' => JobRequisitionRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.job-requisitions.index', compact('requisitions', 'stats', 'status'));
    }

    public function create()
    {
        return view('admin.job-requisitions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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

        $validated['hr_staff_id'] = auth()->id();
        $validated['status'] = 'pending';
        $validated['submitted_at'] = now();

        JobRequisitionRequest::create($validated);

        return redirect()->route('admin.job-requisitions.index')
            ->with('success', 'Job requisition submitted successfully!');
    }

    public function show(JobRequisitionRequest $jobRequisitionRequest)
    {
        $jobRequisitionRequest->load(['hrStaff', 'createdJob.applications']);
        return view('admin.job-requisitions.show', compact('jobRequisitionRequest'));
    }

    public function edit(JobRequisitionRequest $jobRequisitionRequest)
    {
        return view('admin.job-requisitions.edit', compact('jobRequisitionRequest'));
    }

    public function update(Request $request, JobRequisitionRequest $jobRequisitionRequest)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'position_type' => 'required|in:full-time,part-time,contract,internship',
            'urgency' => 'required|in:low,medium,high,critical',
            'budget_range' => 'nullable|numeric|min:0',
            'justification' => 'required|string',
            'requirements' => 'required|string',
            'preferred_qualifications' => 'nullable|string',
        ]);

        $jobRequisitionRequest->update($validated);

        return redirect()->route('admin.job-requisitions.index')
            ->with('success', 'Job requisition updated successfully!');
    }

    public function approve(Request $request, JobRequisitionRequest $jobRequisitionRequest)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string',
        ]);

        try {
            \DB::beginTransaction();

            $jobRequisitionRequest->update([
                'status' => 'approved',
                'admin_notes' => $validated['admin_notes'] ?? null,
                'approved_at' => now(),
            ]);

            // Automatically create a job posting when requisition is approved
            $jobTitle = !empty($jobRequisitionRequest->title) ? $jobRequisitionRequest->title : $jobRequisitionRequest->department . ' Position';

            $jobData = [
                'title' => $jobTitle,
                'description' => $jobRequisitionRequest->job_description ?? $jobRequisitionRequest->justification,
                'requirements' => $jobRequisitionRequest->requirements,
                'location' => $jobRequisitionRequest->location ?? 'N/A',
                'salary_min' => $jobRequisitionRequest->salary_min ?? 0,
                'salary_max' => $jobRequisitionRequest->salary_max ?? 0,
                'employment_type' => $jobRequisitionRequest->position_type,
                'department' => $jobRequisitionRequest->department,
                'status' => 'active', // Set as active so it appears on landing page
                'posted_by' => auth()->id(), // Admin who approved it
                'requisition_id' => $jobRequisitionRequest->id,
                'deadline' => $jobRequisitionRequest->deadline ?? now()->addDays(30),
                'experience_level' => $jobRequisitionRequest->experience_level ?? 'entry',
                'skills_required' => $jobRequisitionRequest->skills_required,
                'benefits' => $jobRequisitionRequest->benefits,
                'remote_allowed' => $jobRequisitionRequest->remote_allowed ?? 0,
            ];

            $job = Job::create($jobData);

            \DB::commit();

            return redirect()->route('admin.job-requisitions.index')
                ->with('success', 'Job requisition approved and job posting created successfully!');
        } catch (\Exception $e) {
            \DB::rollback();
            return redirect()->route('admin.job-requisitions.index')
                ->with('error', 'Error approving requisition: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, JobRequisitionRequest $jobRequisitionRequest)
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $jobRequisitionRequest->update([
            'status' => 'rejected',
            'admin_notes' => $validated['admin_notes'] ?? null,
            'rejected_at' => now(),
        ]);

        return redirect()->route('admin.job-requisitions.index')
            ->with('success', 'Job requisition rejected.');
    }

    public function destroy(JobRequisitionRequest $jobRequisitionRequest)
    {
        $jobRequisitionRequest->delete();
        return redirect()->route('admin.job-requisitions.index')
            ->with('success', 'Job requisition deleted successfully!');
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'requisition_ids' => 'required|array|min:1',
            'requisition_ids.*' => 'exists:job_requisition_requests,id'
        ]);

        $approvedCount = 0;
        $createdJobsCount = 0;

        foreach ($request->requisition_ids as $requisitionId) {
            $requisition = JobRequisitionRequest::find($requisitionId);

            if ($requisition && $requisition->status === 'pending') {
                try {
                    // Approve the requisition
                    $requisition->update([
                        'status' => 'approved',
                        'admin_notes' => 'Bulk approved by admin',
                        'approved_at' => now(),
                    ]);

                    // Create job posting
                    $jobTitle = !empty($requisition->title) ? $requisition->title : $requisition->department . ' Position';

                    Job::create([
                        'title' => $jobTitle,
                        'description' => $requisition->job_description ?? $requisition->justification,
                        'requirements' => $requisition->requirements,
                        'location' => $requisition->location ?? 'N/A',
                        'salary_min' => $requisition->salary_min ?? 0,
                        'salary_max' => $requisition->salary_max ?? 0,
                        'employment_type' => $requisition->position_type,
                        'department' => $requisition->department,
                        'status' => 'active',
                        'posted_by' => auth()->id(),
                        'requisition_id' => $requisition->id,
                        'deadline' => $requisition->deadline ?? now()->addDays(30),
                        'experience_level' => $requisition->experience_level ?? 'entry',
                        'skills_required' => $requisition->skills_required,
                        'benefits' => $requisition->benefits,
                        'remote_allowed' => $requisition->remote_allowed ?? 0,
                    ]);

                    $approvedCount++;
                    $createdJobsCount++;
                } catch (\Exception $e) {
                    // Log the error but continue with other requisitions
                    \Log::error('Error approving requisition ' . $requisitionId . ': ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.job-requisitions.index')
            ->with('success', "Successfully approved {$approvedCount} requisitions and created {$createdJobsCount} job postings!");
    }

    public function bulkCreateJobs(Request $request)
    {
        $request->validate([
            'requisition_ids' => 'required|array|min:1',
            'requisition_ids.*' => 'exists:job_requisition_requests,id'
        ]);

        $createdCount = 0;

        foreach ($request->requisition_ids as $requisitionId) {
            $requisition = JobRequisitionRequest::find($requisitionId);

            if ($requisition && $requisition->status === 'approved' && !$requisition->createdJob) {
                // Create job posting
                Job::create([
                    'title' => $requisition->title,
                    'description' => $requisition->job_description ?? $requisition->justification,
                    'requirements' => $requisition->requirements,
                    'location' => $requisition->location,
                    'salary_min' => $requisition->salary_min,
                    'salary_max' => $requisition->salary_max,
                    'employment_type' => $requisition->position_type,
                    'department' => $requisition->department,
                    'status' => 'active',
                    'posted_by' => auth()->id(),
                    'requisition_id' => $requisition->id,
                    'deadline' => $requisition->deadline,
                    'experience_level' => $requisition->experience_level,
                    'skills_required' => $requisition->skills_required,
                    'benefits' => $requisition->benefits,
                    'remote_allowed' => $requisition->remote_allowed,
                ]);

                $createdCount++;
            }
        }

        return redirect()->route('admin.job-requisitions.index')
            ->with('success', "Successfully created {$createdCount} job postings!");
    }

    public function export(Request $request)
    {
        $status = $request->get('status', 'all');

        $query = JobRequisitionRequest::with(['hrStaff', 'createdJob']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $requisitions = $query->get();

        $filename = 'job-requisitions-' . $status . '-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($requisitions) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'ID',
                'Title',
                'Department',
                'Location',
                'Position Type',
                'Urgency',
                'Status',
                'Requested By',
                'Submitted Date',
                'Approved Date',
                'Rejected Date',
                'Admin Notes'
            ]);

            foreach ($requisitions as $requisition) {
                fputcsv($file, [
                    $requisition->id,
                    $requisition->title,
                    $requisition->department,
                    $requisition->location,
                    $requisition->position_type,
                    $requisition->urgency,
                    $requisition->status,
                    $requisition->hrStaff->name ?? 'N/A',
                    $requisition->submitted_at ? $requisition->submitted_at->format('Y-m-d H:i:s') : 'N/A',
                    $requisition->approved_at ? $requisition->approved_at->format('Y-m-d H:i:s') : 'N/A',
                    $requisition->rejected_at ? $requisition->rejected_at->format('Y-m-d H:i:s') : 'N/A',
                    $requisition->admin_notes ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


