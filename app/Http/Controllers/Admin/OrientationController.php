<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OrientationTracking;
use Illuminate\Http\Request;

class OrientationController extends Controller
{
    public function index()
    {
        $orientationApplications = Application::with(['applicant', 'job'])
            ->where('status', 'orientation')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $activeActivities = OrientationTracking::with(['application.applicant'])
            ->where('status', 'in_progress')
            ->orderBy('started_at', 'desc')
            ->get();

        $completedActivities = OrientationTracking::with(['application.applicant'])
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->limit(10)
            ->get();

        // Calculate statistics
        $stats = [
            'enrolled' => OrientationTracking::count(),
            'in_progress' => OrientationTracking::where('status', 'in_progress')->count(),
            'completed' => OrientationTracking::where('status', 'completed')->count(),
            'certificates' => OrientationTracking::where('status', 'completed')->count()
        ];

        return view('admin.orientation.index', compact('orientationApplications', 'activeActivities', 'completedActivities', 'stats'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'orientationActivities']);

        return view('admin.orientation.show', compact('application'));
    }

    public function createActivity(Request $request, Application $application)
    {
        $request->validate([
            'activity_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'estimated_duration' => 'nullable|integer|min:1'
        ]);

        OrientationTracking::create([
            'application_id' => $application->id,
            'activity_name' => $request->activity_name,
            'description' => $request->description,
            'status' => 'pending',
            'progress_percentage' => 0
        ]);

        return redirect()->back()->with('success', 'Orientation activity created successfully!');
    }

    public function startActivity(OrientationTracking $activity)
    {
        $activity->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);

        return redirect()->back()->with('success', 'Activity started successfully!');
    }

    public function updateProgress(Request $request, OrientationTracking $activity)
    {
        $request->validate([
            'progress_percentage' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string'
        ]);

        $activity->update([
            'progress_percentage' => $request->progress_percentage,
            'notes' => $request->notes
        ]);

        if ($request->progress_percentage >= 100) {
            $activity->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Progress updated successfully!');
    }

    public function completeActivity(OrientationTracking $activity)
    {
        $activity->update([
            'status' => 'completed',
            'progress_percentage' => 100,
            'completed_at' => now()
        ]);

        // Check if all activities are completed
        $allCompleted = $activity->application->orientationActivities()
            ->where('status', '!=', 'completed')
            ->count() === 0;

        if ($allCompleted) {
            $activity->application->update(['status' => 'probation']);
        }

        return redirect()->back()->with('success', 'Activity completed successfully!');
    }

    public function bulkComplete(Request $request)
    {
        $request->validate([
            'activity_ids' => 'required|array',
            'activity_ids.*' => 'exists:orientation_tracking,id'
        ]);

        $activities = OrientationTracking::whereIn('id', $request->activity_ids);

        $activities->update([
            'status' => 'completed',
            'progress_percentage' => 100,
            'completed_at' => now()
        ]);

        return redirect()->back()->with('success', 'Bulk completion successful!');
    }

    public function getProgress(Application $application)
    {
        $activities = $application->orientationActivities;
        $totalActivities = $activities->count();
        $completedActivities = $activities->where('status', 'completed')->count();
        $inProgressActivities = $activities->where('status', 'in_progress')->count();

        $overallProgress = $totalActivities > 0 ? ($completedActivities / $totalActivities) * 100 : 0;

        return response()->json([
            'total' => $totalActivities,
            'completed' => $completedActivities,
            'in_progress' => $inProgressActivities,
            'overall_progress' => round($overallProgress, 2)
        ]);
    }
}
