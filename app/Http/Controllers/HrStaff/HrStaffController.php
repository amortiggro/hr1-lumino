<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ScreeningResult;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\ApplicantTraining;
use App\Models\OrientationTracking;
use App\Models\JobRequisitionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrStaffController extends Controller
{
    // Review applicant profiles
    public function reviewProfile(Request $request, Application $application)
    {
        $request->validate([
            'profile_rating' => 'required|integer|min:1|max:5',
            'strengths' => 'required|string|max:1000',
            'concerns' => 'nullable|string|max:1000',
            'recommendation' => 'required|in:proceed,reject,hold',
            'notes' => 'nullable|string|max:1000'
        ]);

        $application->update([
            'profile_reviewed' => true,
            'profile_rating' => $request->profile_rating,
            'profile_reviewed_by' => Auth::id(),
            'profile_reviewed_at' => now(),
            'profile_notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Profile review completed successfully!');
    }

    // Tag applicants as Pass/Fail in Screening
    public function tagScreeningResult(Request $request, Application $application)
    {
        $request->validate([
            'screening_result' => 'required|in:pass,fail',
            'screening_score' => 'required|integer|min:0|max:100',
            'screening_notes' => 'required|string|max:1000',
            'screening_type' => 'required|in:technical,behavioral,background,reference'
        ]);

        $screeningResult = ScreeningResult::create([
            'application_id' => $application->id,
            'applicant_id' => $application->applicant_id,
            'hr_staff_id' => Auth::id(),
            'status' => $request->screening_result,
            'screening_type' => $request->screening_type,
            'result' => $request->screening_result,
            'score' => $request->screening_score,
            'overall_rating' => $request->screening_score,
            'notes' => $request->screening_notes,
            'screened_at' => now()
        ]);

        // Update application status
        $application->update([
            'status' => $request->screening_result === 'pass' ? 'screening' : 'denied',
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id()
        ]);

        return redirect()->back()->with('success', 'Screening result recorded successfully!');
    }

    // Forward passed applicants to Admin for Interview Management
    public function forwardToAdmin(Request $request, Application $application)
    {
        $request->validate([
            'forward_notes' => 'nullable|string|max:1000',
            'priority_level' => 'required|in:low,medium,high,urgent'
        ]);

        $application->update([
            'status' => 'under_review_admin',
            'forwarded_to_admin' => true,
            'forwarded_at' => now(),
            'forwarded_by' => Auth::id(),
            'forward_notes' => $request->forward_notes,
            'priority_level' => $request->priority_level
        ]);

        return redirect()->back()->with('success', 'Application forwarded to Admin for interview management!');
    }

    // Upload interview feedback
    public function uploadInterviewFeedback(Request $request, Interview $interview)
    {
        $request->validate([
            'feedback_type' => 'required|in:technical,behavioral,cultural,overall',
            'rating' => 'required|integer|min:1|max:10',
            'strengths' => 'required|string|max:500',
            'weaknesses' => 'required|string|max:500',
            'recommendation' => 'required|in:hire,no_hire,maybe',
            'detailed_feedback' => 'nullable|string|max:1000'
        ]);

        $feedback = InterviewFeedback::create([
            'interview_id' => $interview->id,
            'hr_staff_id' => Auth::id(),
            'feedback_type' => $request->feedback_type,
            'rating' => $request->rating,
            'strengths' => $request->strengths,
            'weaknesses' => $request->weaknesses,
            'recommendation' => $request->recommendation,
            'detailed_feedback' => $request->detailed_feedback,
            'submitted_at' => now()
        ]);

        // Update interview status
        $interview->update([
            'status' => 'feedback_submitted',
            'feedback_submitted_at' => now()
        ]);

        return redirect()->back()->with('success', 'Interview feedback uploaded successfully!');
    }

    // Update training/orientation progress
    public function updateTrainingProgress(Request $request, ApplicantTraining $training)
    {
        $request->validate([
            'progress_percentage' => 'required|integer|min:0|max:100',
            'status' => 'required|in:not_started,in_progress,completed,failed',
            'score' => 'nullable|integer|min:0|max:100',
            'completion_notes' => 'nullable|string|max:1000'
        ]);

        $training->update([
            'progress_percentage' => $request->progress_percentage,
            'status' => $request->status,
            'score' => $request->score,
            'completion_notes' => $request->completion_notes,
            'updated_by' => Auth::id(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Training progress updated successfully!');
    }

    public function updateOrientationProgress(Request $request, OrientationTracking $orientation)
    {
        $request->validate([
            'orientation_status' => 'required|in:not_started,in_progress,completed',
            'completion_percentage' => 'required|integer|min:0|max:100',
            'completion_notes' => 'nullable|string|max:1000',
            'facilitator_notes' => 'nullable|string|max:1000'
        ]);

        $orientation->update([
            'status' => $request->orientation_status,
            'completion_percentage' => $request->completion_percentage,
            'completion_notes' => $request->completion_notes,
            'facilitator_notes' => $request->facilitator_notes,
            'updated_by' => Auth::id(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Orientation progress updated successfully!');
    }

    // Send job requisition request to Admin
    public function sendJobRequisitionRequest(Request $request)
    {
        $request->validate([
            'position_title' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'job_description' => 'required|string|max:2000',
            'requirements' => 'required|string|max:2000',
            'location' => 'required|string|max:255',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'number_of_positions' => 'required|integer|min:1',
            'urgency_level' => 'required|in:low,medium,high,urgent',
            'justification' => 'required|string|max:1000',
            'preferred_qualifications' => 'nullable|string|max:1000'
        ]);

        $requisition = JobRequisitionRequest::create([
            'position_title' => $request->position_title,
            'department' => $request->department,
            'job_description' => $request->job_description,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'employment_type' => $request->employment_type,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'number_of_positions' => $request->number_of_positions,
            'urgency_level' => $request->urgency_level,
            'justification' => $request->justification,
            'preferred_qualifications' => $request->preferred_qualifications,
            'status' => 'pending',
            'requested_by' => Auth::id(),
            'requested_at' => now()
        ]);

        return redirect()->back()->with('success', 'Job requisition request sent to Admin successfully!');
    }

    // Bulk operations
    public function bulkScreeningAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:pass,fail,forward',
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'bulk_notes' => 'nullable|string|max:1000'
        ]);

        $applications = Application::whereIn('id', $request->application_ids);

        switch ($request->action) {
            case 'pass':
                foreach ($request->application_ids as $applicationId) {
                    ScreeningResult::create([
                        'application_id' => $applicationId,
                        'result' => 'pass',
                        'score' => 75, // Default score for bulk pass
                        'notes' => $request->bulk_notes ?? 'Bulk screening pass',
                        'screened_by' => Auth::id(),
                        'screened_at' => now()
                    ]);
                }
                $applications->update(['status' => 'screening']);
                break;

            case 'fail':
                foreach ($request->application_ids as $applicationId) {
                    ScreeningResult::create([
                        'application_id' => $applicationId,
                        'result' => 'fail',
                        'score' => 25, // Default score for bulk fail
                        'notes' => $request->bulk_notes ?? 'Bulk screening fail',
                        'screened_by' => Auth::id(),
                        'screened_at' => now()
                    ]);
                }
                $applications->update(['status' => 'denied']);
                break;

            case 'forward':
                $applications->update([
                    'status' => 'under_review_admin',
                    'forwarded_to_admin' => true,
                    'forwarded_at' => now(),
                    'forwarded_by' => Auth::id(),
                    'forward_notes' => $request->bulk_notes ?? 'Bulk forward to admin'
                ]);
                break;
        }

        return redirect()->back()->with('success', 'Bulk action completed successfully!');
    }
}






