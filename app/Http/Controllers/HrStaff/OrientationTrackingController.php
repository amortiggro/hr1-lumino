<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OrientationTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OrientationTrackingController extends Controller
{
    public function index()
    {
        $activities = OrientationTracking::with(['application.applicant', 'application.job'])
            ->whereHas('application', function ($query) {
                $query->where('status', 'approved');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_activities' => OrientationTracking::whereHas('application', function ($query) {
                $query->where('status', 'approved');
            })->count(),
            'in_progress' => OrientationTracking::where('status', 'in_progress')
                ->whereHas('application', function ($query) {
                    $query->where('status', 'approved');
                })->count(),
            'completed_today' => OrientationTracking::where('status', 'completed')
                ->whereDate('completed_at', Carbon::today())->count(),
            'attendance_rate' => OrientationTracking::where('status', 'completed')
                ->whereHas('application', function ($query) {
                    $query->where('status', 'approved');
                })->count() / max(OrientationTracking::whereHas('application', function ($query) {
                    $query->where('status', 'approved');
                })->count(), 1) * 100
        ];

        return view('hr-staff.orientation-tracking.index', compact('activities', 'stats'));
    }

    public function show(OrientationTracking $activity)
    {
        $activity->load(['application.applicant', 'application.job']);

        return view('hr-staff.orientation-tracking.show', compact('activity'));
    }

    public function updateAttendance(Request $request, OrientationTracking $activity)
    {
        $request->validate([
            'attendance_status' => 'required|in:present,absent,late',
            'notes' => 'nullable|string|max:1000'
        ]);

        $activity->update([
            'attendance_status' => $request->attendance_status,
            'attendance_notes' => $request->notes,
            'updated_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Attendance updated successfully!');
    }

    public function flagConcern(Request $request, OrientationTracking $activity)
    {
        $request->validate([
            'concern_description' => 'required|string|max:1000',
            'severity' => 'required|in:low,medium,high,critical'
        ]);

        $activity->update([
            'status' => 'flagged',
            'concern_description' => $request->concern_description,
            'severity' => $request->severity,
            'flagged_by' => Auth::id(),
            'flagged_at' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Concern flagged successfully!');
    }

    public function updateProgress(Request $request, OrientationTracking $activity)
    {
        $request->validate([
            'progress_percentage' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string|max:1000'
        ]);

        $activity->update([
            'progress_percentage' => $request->progress_percentage,
            'progress_notes' => $request->notes,
            'updated_by' => Auth::id()
        ]);

        // Auto-complete if progress is 100%
        if ($request->progress_percentage >= 100) {
            $activity->update([
                'status' => 'completed',
                'completed_at' => Carbon::now(),
                'completed_by' => Auth::id()
            ]);
        }

        return redirect()->back()->with('success', 'Progress updated successfully!');
    }

    public function markComplete(OrientationTracking $activity)
    {
        $activity->update([
            'status' => 'completed',
            'progress_percentage' => 100,
            'completed_at' => Carbon::now(),
            'completed_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Activity marked as completed!');
    }

    public function addNote(Request $request, OrientationTracking $activity)
    {
        $request->validate([
            'notes' => 'required|string|max:1000'
        ]);

        $currentNotes = $activity->notes ?? '';
        $newNotes = $currentNotes . "\n\n" . Carbon::now()->format('Y-m-d H:i') . " - HR Staff Note: " . $request->notes;

        $activity->update([
            'notes' => $newNotes,
            'updated_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Note added successfully!');
    }

    public function trainingReport(Application $application)
    {
        $application->load(['orientationActivities']);

        $totalActivities = $application->orientationActivities->count();
        $completedActivities = $application->orientationActivities->where('status', 'completed')->count();
        $inProgressActivities = $application->orientationActivities->where('status', 'in_progress')->count();
        $flaggedActivities = $application->orientationActivities->where('status', 'flagged')->count();

        $overallProgress = $totalActivities > 0 ? ($completedActivities / $totalActivities) * 100 : 0;

        return view('hr-staff.orientation-tracking.training-report', compact(
            'application',
            'totalActivities',
            'completedActivities',
            'inProgressActivities',
            'flaggedActivities',
            'overallProgress'
        ));
    }
}







