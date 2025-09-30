<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationIntakeController extends Controller
{
    public function index()
    {
        // Show applications assigned to this HR staff OR all applications for review
        $applications = Application::with(['applicant', 'job', 'screeningResults'])
            ->where(function ($query) {
                $query->where('assigned_to', Auth::id())
                    ->orWhere('status', '!=', 'withdrawn');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_applications' => Application::where('status', '!=', 'withdrawn')->count(),
            'pending_review' => Application::where('status', 'pending')->count(),
            'assigned_to_me' => Application::where('assigned_to', Auth::id())->count(),
            'approved' => Application::where('status', 'approved')->count(),
            'denied' => Application::where('status', 'denied')->count(),
            'screened_by_me' => ScreeningResult::where('hr_staff_id', Auth::id())->count()
        ];

        return view('hr-staff.application-intake.index', compact('applications', 'stats'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'screeningResults.hrStaff']);

        $screeningResult = $application->screeningResults()
            ->where('hr_staff_id', Auth::id())
            ->first();

        return view('hr-staff.application-intake.show', compact('application', 'screeningResult'));
    }

    public function filter(Request $request)
    {
        $query = Application::with(['applicant', 'job', 'screeningResults']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $query->whereHas('job', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            $query->whereBetween('created_at', $dates);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'applications' => $applications,
            'html' => view('hr-staff.application-intake.partials.application-list', compact('applications'))->render()
        ]);
    }

    public function reviewProfile(Request $request, Application $application)
    {
        $request->validate([
            'profile_rating' => 'required|integer|between:1,5',
            'strengths' => 'required|string|max:1000',
            'concerns' => 'nullable|string|max:1000',
            'recommendation' => 'required|in:proceed,reject,hold',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            // Create or update profile review
            $application->update([
                'profile_reviewed_by' => Auth::id(),
                'profile_reviewed_at' => now(),
                'profile_rating' => $request->profile_rating,
                'profile_strengths' => $request->strengths,
                'profile_concerns' => $request->concerns,
                'profile_recommendation' => $request->recommendation,
                'profile_notes' => $request->notes,
            ]);

            return redirect()->back()->with('success', 'Profile review submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error submitting profile review: ' . $e->getMessage());
        }
    }

    public function tagScreening(Request $request, Application $application)
    {
        $request->validate([
            'screening_result' => 'required|in:pass,fail',
            'screening_score' => 'required|integer|between:0,100',
            'screening_type' => 'required|in:technical,behavioral,background,reference',
            'screening_notes' => 'required|string|max:1000',
        ]);

        try {
            ScreeningResult::create([
                'applicant_id' => $application->applicant_id,
                'application_id' => $application->id,
                'hr_staff_id' => Auth::id(),
                'status' => $request->screening_result,
                'result' => $request->screening_result, // Map to result field
                'screening_type' => $request->screening_type,
                'score' => $request->screening_score,
                'overall_rating' => $request->screening_score,
                'notes' => $request->screening_notes,
                'screened_at' => now(),
            ]);

            // Update application status based on screening result
            $newStatus = $request->screening_result === 'pass' ? 'screening' : 'denied';
            $application->update(['status' => $newStatus]);

            return redirect()->back()->with('success', 'Screening result submitted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error submitting screening result: ' . $e->getMessage());
        }
    }

    public function forwardToAdmin(Request $request, Application $application)
    {
        try {
            $application->update([
                'status' => 'interview',
                'forwarded_to_admin_at' => now(),
                'forwarded_by' => Auth::id(),
            ]);

            return redirect()->back()->with('success', 'Application forwarded to Admin successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error forwarding application: ' . $e->getMessage());
        }
    }

    public function uploadInterviewFeedback(Request $request, Application $application)
    {
        $request->validate([
            'interview_feedback' => 'required|string|max:2000',
            'interview_score' => 'required|integer|between:1,10',
            'recommendation' => 'required|in:hire,reject,second_interview',
        ]);

        try {
            // Find the interview for this application where the current HR staff is the interviewer
            $interview = $application->interviews()
                ->where('interviewer_id', Auth::id())
                ->latest()
                ->first();

            // If no interview found, create a basic interview record for this HR staff
            if (!$interview) {
                $interview = Interview::create([
                    'application_id' => $application->id,
                    'job_id' => $application->job_id,
                    'interviewer_id' => Auth::id(),
                    'scheduled_at' => now(), // Use current time as placeholder
                    'duration_minutes' => 60, // Default duration
                    'type' => 'general',
                    'status' => 'completed', // Mark as completed since feedback is being provided
                    'location' => 'Office',
                ]);
            }

            // Create interview feedback record
            InterviewFeedback::create([
                'interview_id' => $interview->id,
                'hr_staff_id' => Auth::id(),
                'feedback_type' => 'overall',
                'rating' => $request->interview_score,
                'notes' => $request->interview_feedback,
                'recommendation' => $request->recommendation === 'hire' ? 'hire' : ($request->recommendation === 'reject' ? 'no-hire' : 'maybe'),
                'submitted_at' => now(),
            ]);

            // Update application status based on recommendation
            if ($request->recommendation === 'hire') {
                $application->update(['status' => 'interview_completed']);
            } elseif ($request->recommendation === 'reject') {
                $application->update(['status' => 'not_hired']);
            } else {
                $application->update(['status' => 'interview_completed']); // For second_interview, mark as completed for now
            }

            return redirect()->back()->with('success', 'Interview feedback uploaded successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error uploading interview feedback: ' . $e->getMessage());
        }
    }

    public function updateTrainingProgress(Request $request, Application $application)
    {
        $request->validate([
            'training_progress' => 'required|integer|between:0,100',
            'training_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $application->update([
                'training_progress' => $request->training_progress,
                'training_notes' => $request->training_notes,
                'training_updated_by' => Auth::id(),
                'training_updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Training progress updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating training progress: ' . $e->getMessage());
        }
    }

    public function updateOrientationProgress(Request $request, Application $application)
    {
        $request->validate([
            'orientation_progress' => 'required|integer|between:0,100',
            'orientation_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $application->update([
                'orientation_progress' => $request->orientation_progress,
                'orientation_notes' => $request->orientation_notes,
                'orientation_updated_by' => Auth::id(),
                'orientation_updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Orientation progress updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating orientation progress: ' . $e->getMessage());
        }
    }
}

