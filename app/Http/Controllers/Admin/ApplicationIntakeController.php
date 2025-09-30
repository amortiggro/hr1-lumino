<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationIntakeController extends Controller
{
    public function index()
    {
        $applications = Application::with(['applicant', 'job'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total' => Application::count(),
            'pending' => Application::where('status', 'pending')->count(),
            'screening' => Application::where('status', 'screening')->count(),
            'interview' => Application::where('status', 'interview')->count(),
            'approved' => Application::where('status', 'approved')->count(),
            'denied' => Application::where('status', 'denied')->count(),
        ];

        $recentApplications = Application::with(['applicant', 'job'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $hrStaff = User::where('role', 'hr_staff')->get();

        return view('admin.applications.index', compact('applications', 'stats', 'recentApplications', 'hrStaff'));
    }

    public function filter(Request $request)
    {
        $query = Application::with(['applicant', 'job']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                  ->orWhere('position_applied', 'like', "%{$search}%")
                  ->orWhereHas('applicant', function ($qa) use ($search) {
                      $qa->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('job', function ($qj) use ($search) {
                      $qj->where('title', 'like', "%{$search}%")
                         ->orWhere('department', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('job', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            if (count($dates) === 2) {
                $query->whereBetween('created_at', $dates);
            }
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'applications' => $applications,
            'html' => view('admin.applications.partials.application-list', compact('applications'))->render()
        ]);
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'reviewedBy']);
        
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,screening,interview,approved,denied,pre_boarding,orientation,probation,completed',
            'notes' => 'nullable|string'
        ]);

        // Use model helper to retain status history for in-app notifications
        $application->updateStatus($request->status, $request->notes);
        $application->update([
            'notes' => $request->notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully!');
    }

    public function assignToHrStaff(Request $request, Application $application)
    {
        $request->validate([
            'hr_staff_id' => 'required|exists:users,id'
        ]);

        $application->update([
            'assigned_hr_staff_id' => $request->hr_staff_id
        ]);

        return redirect()->back()->with('success', 'Application assigned to HR Staff successfully!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,deny,assign',
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id'
        ]);

        $apps = Application::whereIn('id', $request->application_ids)->get();

        foreach ($apps as $app) {
            switch ($request->action) {
                case 'approve':
                    $app->updateStatus('approved', 'Bulk approval');
                    $app->update(['reviewed_at' => now(), 'reviewed_by' => auth()->id()]);
                    break;
                case 'deny':
                    $app->updateStatus('denied', 'Bulk denial');
                    $app->update(['reviewed_at' => now(), 'reviewed_by' => auth()->id()]);
                    break;
                case 'assign':
                    if ($request->hr_staff_id) {
                        $app->update(['assigned_hr_staff_id' => $request->hr_staff_id]);
                    }
                    break;
            }
        }

        return redirect()->back()->with('success', 'Bulk action completed successfully!');
    }
}
