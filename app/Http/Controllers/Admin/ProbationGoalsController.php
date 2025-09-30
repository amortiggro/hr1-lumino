<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ProbationGoal;
use Illuminate\Http\Request;

class ProbationGoalsController extends Controller
{
    public function index()
    {
        $probationApplications = Application::with(['applicant', 'job'])
            ->where('status', 'probation')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $goals = ProbationGoal::with(['application.applicant'])
            ->where('status', 'active')
            ->orderBy('target_date', 'asc')
            ->get();

        $completedGoals = ProbationGoal::with(['application.applicant'])
            ->where('status', 'completed')
            ->orderBy('assessed_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.probation-goals.index', compact('probationApplications', 'goals', 'completedGoals'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'probationGoals']);

        return view('admin.probation-goals.show', compact('application'));
    }

    public function createGoal(Request $request, Application $application)
    {
        $request->validate([
            'goal_title' => 'required|string|max:255',
            'goal_description' => 'required|string',
            'category' => 'required|in:technical,soft_skills,productivity,compliance,other',
            'target_percentage' => 'required|integer|min:1|max:100',
            'target_date' => 'required|date|after:today'
        ]);

        ProbationGoal::create([
            'application_id' => $application->id,
            'goal_title' => $request->goal_title,
            'goal_description' => $request->goal_description,
            'category' => $request->category,
            'target_percentage' => $request->target_percentage,
            'target_date' => $request->target_date,
            'status' => 'active',
            'current_progress' => 0
        ]);

        return redirect()->back()->with('success', 'Probation goal created successfully!');
    }

    public function updateProgress(Request $request, ProbationGoal $goal)
    {
        $request->validate([
            'current_progress' => 'required|integer|min:0|max:100',
            'assessment_notes' => 'nullable|string'
        ]);

        $goal->update([
            'current_progress' => $request->current_progress,
            'assessment_notes' => $request->assessment_notes
        ]);

        if ($request->current_progress >= $goal->target_percentage) {
            $goal->update([
                'status' => 'completed',
                'assessed_by' => auth()->id(),
                'assessed_at' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Goal progress updated successfully!');
    }

    public function assessGoal(Request $request, ProbationGoal $goal)
    {
        $request->validate([
            'assessment_notes' => 'required|string|min:10',
            'status' => 'required|in:completed,failed'
        ]);

        $goal->update([
            'status' => $request->status,
            'assessed_by' => auth()->id(),
            'assessed_at' => now(),
            'assessment_notes' => $request->assessment_notes
        ]);

        return redirect()->back()->with('success', 'Goal assessment completed!');
    }

    public function bulkCreate(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'goals' => 'required|array|min:1',
            'goals.*.goal_title' => 'required|string|max:255',
            'goals.*.goal_description' => 'required|string',
            'goals.*.category' => 'required|in:technical,soft_skills,productivity,compliance,other',
            'goals.*.target_percentage' => 'required|integer|min:1|max:100',
            'goals.*.target_date' => 'required|date|after:today'
        ]);

        foreach ($request->goals as $goalData) {
            ProbationGoal::create([
                'application_id' => $request->application_id,
                'goal_title' => $goalData['goal_title'],
                'goal_description' => $goalData['goal_description'],
                'category' => $goalData['category'],
                'target_percentage' => $goalData['target_percentage'],
                'target_date' => $goalData['target_date'],
                'status' => 'active',
                'current_progress' => 0
            ]);
        }

        return redirect()->back()->with('success', 'Bulk goal creation completed!');
    }

    public function getGoalStats(Application $application)
    {
        $goals = $application->probationGoals;
        $totalGoals = $goals->count();
        $completedGoals = $goals->where('status', 'completed')->count();
        $failedGoals = $goals->where('status', 'failed')->count();
        $activeGoals = $goals->where('status', 'active')->count();

        $overallProgress = $totalGoals > 0 ? ($completedGoals / $totalGoals) * 100 : 0;

        return response()->json([
            'total' => $totalGoals,
            'completed' => $completedGoals,
            'failed' => $failedGoals,
            'active' => $activeGoals,
            'overall_progress' => round($overallProgress, 2)
        ]);
    }

    public function getGoalsByCategory(Application $application)
    {
        $goals = $application->probationGoals;
        $categories = ['technical', 'soft_skills', 'productivity', 'compliance', 'other'];
        $stats = [];

        foreach ($categories as $category) {
            $categoryGoals = $goals->where('category', $category);
            $stats[$category] = [
                'total' => $categoryGoals->count(),
                'completed' => $categoryGoals->where('status', 'completed')->count(),
                'failed' => $categoryGoals->where('status', 'failed')->count(),
                'active' => $categoryGoals->where('status', 'active')->count()
            ];
        }

        return response()->json($stats);
    }
}
