<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\PreBoardingTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PreBoardingAssistanceController extends Controller
{
    public function index()
    {
        $applications = Application::with(['applicant', 'job'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_preboarding' => Application::where('status', 'approved')->count(),
            'pending_verification' => PreBoardingTask::where('status', 'pending')->count(),
            'completed_today' => PreBoardingTask::where('status', 'completed')
                ->whereDate('completed_at', Carbon::today())->count(),
            'flagged_issues' => PreBoardingTask::where('status', 'flagged')->count()
        ];

        return view('hr-staff.pre-boarding-assistance.index', compact('applications', 'stats'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job']);

        return view('hr-staff.pre-boarding-assistance.show', compact('application'));
    }

    public function flagIssue(Request $request, PreBoardingTask $task)
    {
        $request->validate([
            'issue_description' => 'required|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent'
        ]);

        $task->update([
            'status' => 'flagged',
            'issue_description' => $request->issue_description,
            'priority' => $request->priority,
            'flagged_by' => Auth::id(),
            'flagged_at' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Issue flagged successfully!');
    }

    public function addNote(Request $request, PreBoardingTask $task)
    {
        $request->validate([
            'notes' => 'required|string|max:1000'
        ]);

        $currentNotes = $task->notes ?? '';
        $newNotes = $currentNotes . "\n\n" . Carbon::now()->format('Y-m-d H:i') . " - HR Staff Note: " . $request->notes;

        $task->update([
            'notes' => $newNotes,
            'last_updated_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Note added successfully!');
    }

    public function markComplete(PreBoardingTask $task)
    {
        $task->update([
            'status' => 'completed',
            'completed_at' => Carbon::now(),
            'completed_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Task marked as completed!');
    }

    public function sendToAdmin(Request $request, Application $application)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'priority' => 'required|in:low,medium,high,urgent'
        ]);

        // Create a note for admin
        $application->update([
            'notes' => ($application->notes ?? '') . "\n\n" . Carbon::now()->format('Y-m-d H:i') .
                " - HR Staff Alert: " . $request->message . " (Priority: " . $request->priority . ")"
        ]);

        return redirect()->back()->with('success', 'Message sent to Admin successfully!');
    }

    public function progressReport(Application $application)
    {
        $application->load(['preBoardingTasks']);

        $totalTasks = $application->preBoardingTasks->count();
        $completedTasks = $application->preBoardingTasks->where('status', 'completed')->count();
        $pendingTasks = $application->preBoardingTasks->where('status', 'pending')->count();
        $flaggedTasks = $application->preBoardingTasks->where('status', 'flagged')->count();

        $progressPercentage = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;

        return view('hr-staff.pre-boarding-assistance.progress-report', compact(
            'application',
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'flaggedTasks',
            'progressPercentage'
        ));
    }
}
