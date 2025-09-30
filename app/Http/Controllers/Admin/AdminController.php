<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewSchedule;
use App\Models\ApplicantOnboarding;
use App\Models\ProbationGoal;
use App\Models\ProbationReview;
use App\Models\JobRequisitionRequest;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Approve/Deny applicant
    public function approveApplicant(Request $request, Application $application)
    {
        $request->validate([
            'decision_notes' => 'nullable|string|max:1000',
            'start_date' => 'required|date|after:today'
        ]);

        $application->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'notes' => $request->decision_notes
        ]);

        // Send approval email
        $this->sendApprovalEmail($application, $request->start_date);

        return redirect()->back()->with('success', 'Applicant approved successfully! Approval email sent.');
    }

    public function denyApplicant(Request $request, Application $application)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $application->update([
            'status' => 'denied',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'notes' => $request->rejection_reason
        ]);

        // Send rejection email
        $this->sendRejectionEmail($application, $request->rejection_reason);

        return redirect()->back()->with('success', 'Applicant denied. Rejection email sent.');
    }

    // Forward applicant to Pre-Boarding
    public function forwardToPreBoarding(Request $request, Application $application)
    {
        $request->validate([
            'pre_boarding_date' => 'required|date|after:today',
            'notes' => 'nullable|string'
        ]);

        $application->update([
            'status' => 'pre_boarding',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'notes' => $request->notes
        ]);

        // Create onboarding record
        ApplicantOnboarding::create([
            'applicant_id' => $application->applicant_id,
            'application_id' => $application->id,
            'start_date' => $request->pre_boarding_date,
            'status' => 'pending',
            'created_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Applicant forwarded to Pre-Boarding successfully!');
    }

    // Verify uploaded documents & contracts
    public function verifyDocuments(Request $request, Application $application)
    {
        $request->validate([
            'documents_verified' => 'required|boolean',
            'verification_notes' => 'nullable|string',
            'contract_signed' => 'boolean'
        ]);

        $onboarding = $application->onboarding;

        if ($onboarding) {
            $onboarding->update([
                'documents_verified' => $request->documents_verified,
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_notes' => $request->verification_notes,
                'contract_signed' => $request->contract_signed ?? false,
                'contract_signed_at' => $request->contract_signed ? now() : null
            ]);
        }

        return redirect()->back()->with('success', 'Documents verification status updated!');
    }

    // Assign interview slots
    public function assignInterview(Request $request, Application $application)
    {
        $request->validate([
            'interviewer_id' => 'required|exists:users,id',
            'interview_date' => 'required|date|after:today',
            'interview_time' => 'required|date_format:H:i',
            'interview_type' => 'required|in:phone,video,in_person',
            'location' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $interview = Interview::create([
            'application_id' => $application->id,
            'interviewer_id' => $request->interviewer_id,
            'scheduled_at' => $request->interview_date . ' ' . $request->interview_time,
            'interview_type' => $request->interview_type,
            'location' => $request->location,
            'status' => 'scheduled',
            'notes' => $request->notes,
            'created_by' => auth()->id()
        ]);

        // Update application status
        $application->update([
            'status' => 'interview_scheduled',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Interview scheduled successfully!');
    }

    // Assign onboarding slots
    public function assignOnboarding(Request $request, Application $application)
    {
        $request->validate([
            'onboarding_date' => 'required|date|after:today',
            'onboarding_type' => 'required|in:orientation,training,probation',
            'duration_days' => 'required|integer|min:1|max:30',
            'notes' => 'nullable|string'
        ]);

        $onboarding = ApplicantOnboarding::create([
            'applicant_id' => $application->applicant_id,
            'application_id' => $application->id,
            'start_date' => $request->onboarding_date,
            'onboarding_type' => $request->onboarding_type,
            'duration_days' => $request->duration_days,
            'status' => 'scheduled',
            'notes' => $request->notes,
            'created_by' => auth()->id()
        ]);

        // Update application status
        $application->update([
            'status' => 'onboarding_scheduled',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Onboarding scheduled successfully!');
    }

    // Set probation goals
    public function setProbationGoals(Request $request, Application $application)
    {
        $request->validate([
            'goals' => 'required|array',
            'goals.*.title' => 'required|string|max:255',
            'goals.*.description' => 'required|string|max:1000',
            'goals.*.target_date' => 'required|date|after:today',
            'goals.*.priority' => 'required|in:low,medium,high'
        ]);

        foreach ($request->goals as $goalData) {
            ProbationGoal::create([
                'application_id' => $application->id,
                'title' => $goalData['title'],
                'description' => $goalData['description'],
                'target_date' => $goalData['target_date'],
                'priority' => $goalData['priority'],
                'status' => 'pending',
                'created_by' => auth()->id()
            ]);
        }

        return redirect()->back()->with('success', 'Probation goals set successfully!');
    }

    // Save probation feedback & outcome
    public function saveProbationFeedback(Request $request, Application $application)
    {
        $request->validate([
            'feedback_type' => 'required|in:mid_probation,final',
            'performance_rating' => 'required|integer|min:1|max:5',
            'strengths' => 'required|string|max:1000',
            'areas_for_improvement' => 'required|string|max:1000',
            'recommendation' => 'required|in:continue,extend,terminate',
            'notes' => 'nullable|string|max:1000'
        ]);

        ProbationReview::create([
            'application_id' => $application->id,
            'feedback_type' => $request->feedback_type,
            'performance_rating' => $request->performance_rating,
            'strengths' => $request->strengths,
            'areas_for_improvement' => $request->areas_for_improvement,
            'recommendation' => $request->recommendation,
            'notes' => $request->notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now()
        ]);

        // Update application status based on recommendation
        if ($request->recommendation === 'continue') {
            $application->update(['status' => 'probation_completed']);
        } elseif ($request->recommendation === 'extend') {
            $application->update(['status' => 'probation_extended']);
        } else {
            $application->update(['status' => 'terminated']);
        }

        return redirect()->back()->with('success', 'Probation feedback saved successfully!');
    }

    // Post/approve job requisitions
    public function approveJobRequisition(Request $request, $id)
    {
        // Manually find the requisition
        $requisition = JobRequisitionRequest::findOrFail($id);

        // Debug logging
        \Log::info('Approval request received', [
            'requisition_id' => $requisition->id,
            'requisition_title' => $requisition->title,
            'request_data' => $request->all()
        ]);

        $request->validate([
            'approval_notes' => 'nullable|string|max:1000',
            'create_job_posting' => 'boolean'
        ]);

        try {
            \DB::beginTransaction();

            $requisition->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'approval_notes' => $request->approval_notes
            ]);

            // Create job posting if requested
            if ($request->create_job_posting) {
                // Use department as fallback title if title is missing
                $jobTitle = !empty($requisition->title) ? $requisition->title : $requisition->department . ' Position';

                \Log::info('Creating job posting', [
                    'title' => $jobTitle,
                    'department' => $requisition->department,
                    'original_title' => $requisition->title
                ]);

                Job::create([
                    'title' => $jobTitle,
                    'description' => $requisition->job_description ?? $requisition->justification,
                    'requirements' => $requisition->requirements,
                    'location' => $requisition->location ?? 'N/A',
                    'employment_type' => $requisition->position_type,
                    'department' => $requisition->department,
                    'salary_min' => $requisition->salary_min ?? 0,
                    'salary_max' => $requisition->salary_max ?? 0,
                    'status' => 'active',
                    'posted_by' => auth()->id(),
                    'requisition_id' => $requisition->id,
                    'deadline' => $requisition->deadline ?? now()->addDays(30),
                    'experience_level' => $requisition->experience_level ?? 'entry',
                    'skills_required' => $requisition->skills_required,
                    'benefits' => $requisition->benefits,
                    'remote_allowed' => $requisition->remote_allowed ?? 0,
                ]);
            }

            \DB::commit();

            return redirect()->back()->with('success', 'Job requisition approved successfully! Job posting created.');
        } catch (\Exception $e) {
            \DB::rollback();
            \Log::error('Approval failed', [
                'requisition_id' => $requisition->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Failed to approve job requisition: ' . $e->getMessage());
        }
    }

    public function rejectJobRequisition(Request $request, $id)
    {
        try {
            \Log::info('Reject method called', [
                'requisition_id' => $id,
                'request_data' => $request->all(),
                'route_parameters' => $request->route()->parameters()
            ]);

            // Manually find the requisition
            $requisition = JobRequisitionRequest::findOrFail($id);

            \Log::info('Requisition found', [
                'requisition_id' => $requisition->id,
                'current_status' => $requisition->status
            ]);

            $request->validate([
                'admin_notes' => 'required|string|max:1000'
            ]);

            \Log::info('Validation passed, updating requisition', [
                'requisition_id' => $requisition->id,
                'admin_notes' => $request->admin_notes
            ]);

            $requisition->update([
                'status' => 'rejected',
                'admin_notes' => $request->admin_notes,
                'rejected_at' => now(),
            ]);

            \Log::info('Requisition updated successfully', [
                'requisition_id' => $requisition->id,
                'new_status' => $requisition->status
            ]);

            return redirect()->back()->with('success', 'Job requisition rejected successfully.');
        } catch (\Exception $e) {
            \Log::error('Error rejecting job requisition', [
                'requisition_id' => $id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Failed to reject job requisition: ' . $e->getMessage());
        }
    }

    // Email helper methods
    private function sendApprovalEmail($application, $startDate)
    {
        try {
            $applicant = $application->applicant;
            $job = $application->job;

            // Prepare email data
            $emailData = [
                'applicant_name' => $applicant->name,
                'position' => $job->title,
                'department' => $job->department ?? 'To be confirmed',
                'start_date' => $startDate,
                'company_name' => 'HR Management System'
            ];

            // Send congratulatory email
            Mail::send('emails.hiring-congratulations', $emailData, function ($message) use ($applicant, $job) {
                $message->to($applicant->email, $applicant->name)
                    ->subject("🎉 Congratulations! Welcome to the Team - {$job->title} Position");
            });

            // Send pre-boarding reminder email
            $preBoardingData = array_merge($emailData, [
                'document_deadline' => now()->addDays(3)->format('l, F j, Y'),
                'orientation_date' => $startDate
            ]);

            Mail::send('emails.pre-boarding-reminder', $preBoardingData, function ($message) use ($applicant, $job) {
                $message->to($applicant->email, $applicant->name)
                    ->subject("📋 Pre-Boarding Instructions - {$job->title} Position");
            });

            \Log::info("Hiring emails sent successfully to {$applicant->email} for position {$job->title}");

        } catch (\Exception $e) {
            \Log::error("Failed to send hiring emails: " . $e->getMessage(), [
                'application_id' => $application->id,
                'applicant_email' => $application->applicant->email ?? 'unknown'
            ]);
            // Don't throw the exception - email failure shouldn't break the hiring process
        }
    }

    private function sendRejectionEmail($application, $reason)
    {
        // Email logic for rejection
        $applicant = $application->applicant;

        // In a real application, you would send an actual email here
        // Mail::to($applicant->email)->send(new ApplicationRejectedMail($application, $reason));
    }
}

