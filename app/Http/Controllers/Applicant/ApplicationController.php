<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        $applications = $applicant->applications()
            ->with(['job', 'screeningResults', 'interviews'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('applicant.applications.index', compact('applications'));
    }

    public function downloadResume(Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure applicant can only download their own resume
        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        if (!$application->resume_path) {
            abort(404, 'Resume not found');
        }

        $path = storage_path('app/public/' . ltrim($application->resume_path, '/'));
        if (!file_exists($path)) {
            abort(404, 'Resume file missing');
        }

        return response()->download($path, basename($path));
    }

    public function show(Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure applicant can only view their own applications
        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $application->load(['job', 'screeningResults', 'interviews', 'onboarding', 'training']);

        return view('applicant.applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure applicant can only update their own application and only when in editable states
        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $request->validate([
            'cover_letter' => 'nullable|string|max:5000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $updates = [];
        if ($request->filled('cover_letter')) {
            $updates['cover_letter'] = $request->cover_letter;
        }

        if ($request->hasFile('resume')) {
            $path = $request->file('resume')->store('resumes', 'public');
            $updates['resume_path'] = $path;
        }

        if (!empty($updates)) {
            $application->update($updates);
        }

        return redirect()->route('applicant.applications.show', $application)
            ->with('success', 'Application updated successfully.');
    }

    public function confirmInterview(Request $request, Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $request->validate([
            'interview_id' => 'required|exists:interviews,id',
            'confirmation' => 'required|boolean',
        ]);

        $interview = $application->interviews()->findOrFail($request->interview_id);

        if ($request->confirmation) {
            $interview->update(['applicant_confirmed' => true, 'confirmed_at' => now()]);
            $message = 'Interview attendance confirmed successfully!';
        } else {
            $interview->update(['applicant_confirmed' => false, 'confirmed_at' => now()]);
            $message = 'Interview attendance declined.';
        }

        return back()->with('success', $message);
    }

    public function withdrawApplication(Request $request, Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $request->validate([
            'withdrawal_reason' => 'nullable|string|max:1000'
        ]);

        $application->update([
            'status' => 'withdrawn',
            'withdrawn_at' => now(),
            'withdrawal_reason' => $request->withdrawal_reason
        ]);

        return redirect()->route('applicant.applications.index')
            ->with('success', 'Application withdrawn successfully.');
    }

    public function rescheduleInterview(Request $request, Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $request->validate([
            'interview_id' => 'required|exists:interviews,id',
            'requested_date' => 'required|date|after:today',
            'requested_time' => 'required|date_format:H:i',
            'reschedule_reason' => 'required|string|max:1000'
        ]);

        $interview = $application->interviews()->findOrFail($request->interview_id);

        $interview->update([
            'reschedule_requested' => true,
            'requested_date' => $request->requested_date,
            'requested_time' => $request->requested_time,
            'reschedule_reason' => $request->reschedule_reason,
            'reschedule_requested_at' => now()
        ]);

        return redirect()->back()->with('success', 'Interview reschedule request submitted successfully!');
    }

    public function declineInterview(Request $request, Application $application)
    {
        $applicant = Auth::guard('applicant')->user();

        if ($application->applicant_id !== $applicant->id) {
            abort(403);
        }

        $request->validate([
            'interview_id' => 'required|exists:interviews,id',
            'decline_reason' => 'required|string|max:1000'
        ]);

        $interview = $application->interviews()->findOrFail($request->interview_id);

        $interview->update([
            'applicant_confirmed' => false,
            'declined_at' => now(),
            'decline_reason' => $request->decline_reason,
            'status' => 'declined'
        ]);

        return redirect()->back()->with('success', 'Interview declined successfully.');
    }
}
