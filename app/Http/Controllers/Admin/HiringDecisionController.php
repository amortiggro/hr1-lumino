<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\HiringDecision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HiringDecisionController extends Controller
{
    public function index()
    {
        $applications = Application::with(['applicant', 'job'])
            ->whereIn('status', ['interview', 'screening'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $recentDecisions = HiringDecision::with(['application.applicant', 'application.job'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.hiring-decisions.index', compact('applications', 'recentDecisions'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'interviews']);

        return view('admin.hiring-decisions.show', compact('application'));
    }

    public function approve(Request $request, Application $application)
    {
        $request->validate([
            'decision_notes' => 'nullable|string',
            'start_date' => 'required|date|after:today'
        ]);

        // Create hiring decision record
        HiringDecision::create([
            'application_id' => $application->id,
            'decision' => 'approved',
            'admin_id' => auth()->id(),
            'decision_notes' => $request->decision_notes,
            'decision_date' => now()
        ]);

        // Update application status
        $application->update([
            'status' => 'pre_boarding',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'notes' => $request->decision_notes
        ]);

        // Send approval email
        $this->sendApprovalEmail($application);

        return redirect()->route('admin.hiring-decisions.index')
            ->with('success', 'Application approved! Applicant has been notified.');
    }

    public function deny(Request $request, Application $application)
    {
        $request->validate([
            'decision_notes' => 'required|string|min:10'
        ]);

        // Create hiring decision record
        HiringDecision::create([
            'application_id' => $application->id,
            'decision' => 'denied',
            'admin_id' => auth()->id(),
            'decision_notes' => $request->decision_notes,
            'decision_date' => now()
        ]);

        // Update application status
        $application->update([
            'status' => 'denied',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
            'notes' => $request->decision_notes
        ]);

        // Send rejection email
        $this->sendRejectionEmail($application, $request->decision_notes);

        return redirect()->route('admin.hiring-decisions.index')
            ->with('success', 'Application denied. Rejection email sent to applicant.');
    }

    private function sendApprovalEmail($application)
    {
        try {
            $applicant = $application->applicant;
            $job = $application->job;

            // Prepare email data
            $emailData = [
                'applicant_name' => $applicant->name,
                'position' => $job->title,
                'department' => $job->department ?? 'To be confirmed',
                'start_date' => $application->start_date ?? 'To be confirmed',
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
                'orientation_date' => $application->start_date ?? 'First day of employment'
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

    private function sendRejectionEmail($application, $notes)
    {
        // Email logic for rejection
        $data = [
            'applicant_name' => $application->applicant->name,
            'position' => $application->job->title,
            'notes' => $notes,
            'company_name' => 'HR1 Recruitment System'
        ];

        Mail::send('emails.application-rejected', $data, function ($message) use ($application) {
            $message->to($application->applicant->email)
                ->subject('Application Status Update');
        });
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'start_date' => 'required|date|after:today'
        ]);

        $applications = Application::whereIn('id', $request->application_ids)
            ->whereIn('status', ['interview', 'screening']);

        foreach ($applications->get() as $application) {
            $this->approve($request, $application);
        }

        return redirect()->back()->with('success', 'Bulk approval completed successfully!');
    }
}
