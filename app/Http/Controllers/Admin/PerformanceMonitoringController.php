<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\PerformanceMonitoring;
use App\Models\ProbationGoal;
use Illuminate\Http\Request;

class PerformanceMonitoringController extends Controller
{
    public function index()
    {
        $employees = Application::with(['applicant', 'job'])
            ->where('status', 'probation')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $recentAssessments = PerformanceMonitoring::with(['application.applicant', 'assessor'])
            ->orderBy('assessment_date', 'desc')
            ->limit(10)
            ->get();

        $pendingReviews = PerformanceMonitoring::where('hr_reviewed', false)
            ->orWhere('admin_reviewed', false)
            ->with(['application.applicant'])
            ->get();

        return view('admin.performance-monitoring.index', compact('employees', 'recentAssessments', 'pendingReviews'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'probationGoals', 'performanceAssessments']);

        return view('admin.performance-monitoring.show', compact('application'));
    }

    public function createAssessment(Request $request, Application $application)
    {
        $request->validate([
            'assessment_type' => 'required|in:weekly,monthly,final',
            'assessment_date' => 'required|date',
            'overall_score' => 'nullable|integer|min:0|max:100',
            'category_scores' => 'nullable|array',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'recommendation' => 'nullable|in:continue,extend_probation,terminate'
        ]);

        PerformanceMonitoring::create([
            'application_id' => $application->id,
            'assessor_id' => auth()->id(),
            'assessment_date' => $request->assessment_date,
            'assessment_type' => $request->assessment_type,
            'overall_score' => $request->overall_score,
            'category_scores' => $request->category_scores,
            'strengths' => $request->strengths,
            'areas_for_improvement' => $request->areas_for_improvement,
            'recommendations' => $request->recommendations,
            'recommendation' => $request->recommendation
        ]);

        return redirect()->back()->with('success', 'Performance assessment created successfully!');
    }

    public function updateAssessment(Request $request, PerformanceMonitoring $assessment)
    {
        $request->validate([
            'overall_score' => 'nullable|integer|min:0|max:100',
            'category_scores' => 'nullable|array',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'recommendation' => 'nullable|in:continue,extend_probation,terminate'
        ]);

        $assessment->update($request->only([
            'overall_score',
            'category_scores',
            'strengths',
            'areas_for_improvement',
            'recommendations',
            'recommendation'
        ]));

        return redirect()->back()->with('success', 'Assessment updated successfully!');
    }

    public function hrReview(PerformanceMonitoring $assessment)
    {
        $assessment->update(['hr_reviewed' => true]);

        return redirect()->back()->with('success', 'HR review completed!');
    }

    public function adminReview(PerformanceMonitoring $assessment)
    {
        $assessment->update(['admin_reviewed' => true]);

        return redirect()->back()->with('success', 'Admin review completed!');
    }

    public function generateReport(Application $application)
    {
        $assessments = $application->performanceAssessments()
            ->orderBy('assessment_date', 'asc')
            ->get();

        $goals = $application->probationGoals;

        $report = [
            'applicant' => $application->applicant,
            'job' => $application->job,
            'assessments' => $assessments,
            'goals' => $goals,
            'overall_progress' => $this->calculateOverallProgress($application),
            'recommendations' => $this->generateRecommendations($application)
        ];

        return view('admin.performance-monitoring.report', compact('report'));
    }

    public function bulkReview(Request $request)
    {
        $request->validate([
            'assessment_ids' => 'required|array',
            'assessment_ids.*' => 'exists:performance_monitoring,id',
            'review_type' => 'required|in:hr,admin'
        ]);

        $assessments = PerformanceMonitoring::whereIn('id', $request->assessment_ids);

        if ($request->review_type === 'hr') {
            $assessments->update(['hr_reviewed' => true]);
        } else {
            $assessments->update(['admin_reviewed' => true]);
        }

        return redirect()->back()->with('success', 'Bulk review completed!');
    }

    private function calculateOverallProgress($application)
    {
        $goals = $application->probationGoals;
        $totalGoals = $goals->count();
        $completedGoals = $goals->where('status', 'completed')->count();

        $assessments = $application->performanceAssessments;
        $avgScore = $assessments->avg('overall_score') ?? 0;

        return [
            'goals_completion' => $totalGoals > 0 ? ($completedGoals / $totalGoals) * 100 : 0,
            'average_score' => round($avgScore, 2),
            'total_assessments' => $assessments->count()
        ];
    }

    private function generateRecommendations($application)
    {
        $assessments = $application->performanceAssessments;
        $goals = $application->probationGoals;

        $recommendations = [];

        // Analyze performance trends
        if ($assessments->count() > 1) {
            $scores = $assessments->pluck('overall_score')->toArray();
            $trend = end($scores) - reset($scores);

            if ($trend > 10) {
                $recommendations[] = 'Strong performance improvement observed. Consider early completion of probation.';
            } elseif ($trend < -10) {
                $recommendations[] = 'Performance decline detected. Immediate intervention required.';
            }
        }

        // Analyze goal completion
        $completedGoals = $goals->where('status', 'completed')->count();
        $totalGoals = $goals->count();

        if ($totalGoals > 0) {
            $completionRate = ($completedGoals / $totalGoals) * 100;

            if ($completionRate >= 80) {
                $recommendations[] = 'High goal completion rate. Employee shows strong commitment.';
            } elseif ($completionRate < 50) {
                $recommendations[] = 'Low goal completion rate. Additional support and training needed.';
            }
        }

        return $recommendations;
    }

    public function getAssessmentStats(Application $application)
    {
        $assessments = $application->performanceAssessments;

        return response()->json([
            'total_assessments' => $assessments->count(),
            'average_score' => round($assessments->avg('overall_score') ?? 0, 2),
            'latest_score' => $assessments->latest('assessment_date')->first()->overall_score ?? 0,
            'performance_trend' => $this->calculateTrend($assessments)
        ]);
    }

    private function calculateTrend($assessments)
    {
        if ($assessments->count() < 2)
            return 'insufficient_data';

        $scores = $assessments->orderBy('assessment_date')->pluck('overall_score')->toArray();
        $firstScore = reset($scores);
        $lastScore = end($scores);

        if ($lastScore > $firstScore + 10)
            return 'improving';
        if ($lastScore < $firstScore - 10)
            return 'declining';
        return 'stable';
    }
}
