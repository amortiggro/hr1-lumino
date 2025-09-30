<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterviewEvaluationController extends Controller
{
    public function index()
    {
        $evaluations = InterviewEvaluation::with(['application', 'applicant', 'interview'])
            ->where('hr_staff_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('hr-staff.interview-evaluations.index', compact('evaluations'));
    }

    public function create(Request $request)
    {
        $applicationId = $request->get('application_id');
        $interviewId = $request->get('interview_id');

        $application = null;
        $interview = null;

        if ($applicationId) {
            $application = Application::with(['applicant', 'job'])->findOrFail($applicationId);
        }

        if ($interviewId) {
            $interview = Interview::with(['application'])->findOrFail($interviewId);
            $application = $interview->application;
        }

        return view('hr-staff.interview-evaluations.create', compact('application', 'interview'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'interview_id' => 'nullable|exists:interviews,id',
            'interview_type' => 'required|string|max:255',
            'interview_date' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'location' => 'nullable|string|max:255',
            'technical_skills' => 'nullable|integer|min:1|max:10',
            'communication_skills' => 'nullable|integer|min:1|max:10',
            'problem_solving' => 'nullable|integer|min:1|max:10',
            'cultural_fit' => 'nullable|integer|min:1|max:10',
            'experience_relevance' => 'nullable|integer|min:1|max:10',
            'overall_rating' => 'nullable|integer|min:1|max:10',
            'recommendation' => 'required|in:pass,fail,conditional',
            'strengths' => 'nullable|string|max:2000',
            'weaknesses' => 'nullable|string|max:2000',
            'notes' => 'nullable|string|max:2000',
            'recommendations' => 'nullable|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            $application = Application::findOrFail($request->application_id);

            $evaluation = InterviewEvaluation::create([
                'application_id' => $request->application_id,
                'interview_id' => $request->interview_id,
                'hr_staff_id' => Auth::id(),
                'applicant_id' => $application->applicant_id,
                'interview_type' => $request->interview_type,
                'interview_date' => $request->interview_date,
                'duration_minutes' => $request->duration_minutes,
                'location' => $request->location,
                'technical_skills' => $request->technical_skills,
                'communication_skills' => $request->communication_skills,
                'problem_solving' => $request->problem_solving,
                'cultural_fit' => $request->cultural_fit,
                'experience_relevance' => $request->experience_relevance,
                'overall_rating' => $request->overall_rating,
                'recommendation' => $request->recommendation,
                'strengths' => $request->strengths,
                'weaknesses' => $request->weaknesses,
                'notes' => $request->notes,
                'recommendations' => $request->recommendations,
                'status' => 'submitted'
            ]);

            // Update application status
            $application->markInterviewCompleted();

            DB::commit();

            return redirect()->route('hr-staff.interview-evaluations.show', $evaluation)
                ->with('success', 'Interview evaluation submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to submit evaluation: ' . $e->getMessage());
        }
    }

    public function show(InterviewEvaluation $interviewEvaluation)
    {
        $interviewEvaluation->load(['application.applicant', 'application.job', 'interview', 'hrStaff']);

        return view('hr-staff.interview-evaluations.show', compact('interviewEvaluation'));
    }

    public function edit(InterviewEvaluation $interviewEvaluation)
    {
        // Only allow editing if status is draft
        if ($interviewEvaluation->status !== 'draft') {
            return redirect()->route('hr-staff.interview-evaluations.show', $interviewEvaluation)
                ->with('error', 'Cannot edit submitted evaluation.');
        }

        $interviewEvaluation->load(['application.applicant', 'application.job', 'interview']);

        return view('hr-staff.interview-evaluations.edit', compact('interviewEvaluation'));
    }

    public function update(Request $request, InterviewEvaluation $interviewEvaluation)
    {
        // Only allow updating if status is draft
        if ($interviewEvaluation->status !== 'draft') {
            return redirect()->route('hr-staff.interview-evaluations.show', $interviewEvaluation)
                ->with('error', 'Cannot edit submitted evaluation.');
        }

        $request->validate([
            'interview_type' => 'required|string|max:255',
            'interview_date' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'location' => 'nullable|string|max:255',
            'technical_skills' => 'nullable|integer|min:1|max:10',
            'communication_skills' => 'nullable|integer|min:1|max:10',
            'problem_solving' => 'nullable|integer|min:1|max:10',
            'cultural_fit' => 'nullable|integer|min:1|max:10',
            'experience_relevance' => 'nullable|integer|min:1|max:10',
            'overall_rating' => 'nullable|integer|min:1|max:10',
            'recommendation' => 'required|in:pass,fail,conditional',
            'strengths' => 'nullable|string|max:2000',
            'weaknesses' => 'nullable|string|max:2000',
            'notes' => 'nullable|string|max:2000',
            'recommendations' => 'nullable|string|max:2000',
        ]);

        try {
            $interviewEvaluation->update($request->all());

            return redirect()->route('hr-staff.interview-evaluations.show', $interviewEvaluation)
                ->with('success', 'Interview evaluation updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update evaluation: ' . $e->getMessage());
        }
    }

    public function submit(InterviewEvaluation $interviewEvaluation)
    {
        try {
            $interviewEvaluation->update(['status' => 'submitted']);

            // Update application status
            $interviewEvaluation->application->markInterviewCompleted();

            return redirect()->route('hr-staff.interview-evaluations.show', $interviewEvaluation)
                ->with('success', 'Interview evaluation submitted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to submit evaluation: ' . $e->getMessage());
        }
    }

    public function destroy(InterviewEvaluation $interviewEvaluation)
    {
        // Only allow deletion if status is draft
        if ($interviewEvaluation->status !== 'draft') {
            return redirect()->route('hr-staff.interview-evaluations.index')
                ->with('error', 'Cannot delete submitted evaluation.');
        }

        try {
            $interviewEvaluation->delete();

            return redirect()->route('hr-staff.interview-evaluations.index')
                ->with('success', 'Interview evaluation deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete evaluation: ' . $e->getMessage());
        }
    }

    public function getApplicationsForEvaluation()
    {
        $applications = Application::with(['applicant', 'job'])
            ->where('status', 'interview_completed')
            ->whereDoesntHave('interviewEvaluations', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })
            ->orderBy('interview_completed_at', 'desc')
            ->get();

        return response()->json($applications);
    }
}