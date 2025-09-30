<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $settings = $this->getApplicantSettings($applicant->id);

        return view('applicant.settings.index', compact('applicant', 'settings'));
    }

    public function update(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        $request->validate([
            'email_notifications' => 'boolean',
            'job_alerts' => 'boolean',
            'application_updates' => 'boolean',
            'marketing_emails' => 'boolean',
            'interview_reminders' => 'boolean',
            'onboarding_updates' => 'boolean',
            'privacy_consent' => 'boolean',
            'data_processing_consent' => 'boolean',
            'timezone' => 'nullable|string',
            'language' => 'nullable|string|in:en,es,fr,de',
        ]);

        // Update applicant settings
        $this->updateApplicantSettings($applicant->id, $request->all());

        return redirect()->route('applicant.settings.index')
            ->with('success', 'Settings updated successfully!');
    }

    public function deleteAccount(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        $request->validate([
            'confirmation' => 'required|in:DELETE',
            'reason' => 'nullable|string|max:500'
        ]);

        // Log the deletion request
        \Log::info('Applicant account deletion requested', [
            'applicant_id' => $applicant->id,
            'email' => $applicant->email,
            'reason' => $request->reason
        ]);

        // Soft delete the applicant account
        $applicant->update([
            'deleted_at' => now(),
            'deletion_reason' => $request->reason
        ]);

        // Logout the user
        Auth::guard('applicant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Your account has been deleted successfully.');
    }

    public function exportData(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        // Generate data export
        $exportData = [
            'personal_info' => [
                'name' => $applicant->name,
                'email' => $applicant->email,
                'phone' => $applicant->phone,
                'address' => $applicant->address,
                'created_at' => $applicant->created_at,
            ],
            'applications' => $applicant->applications()->with('job')->get()->map(function ($application) {
                return [
                    'id' => $application->id,
                    'job_title' => $application->job->title ?? 'N/A',
                    'status' => $application->status,
                    'applied_at' => $application->applied_at,
                    'notes' => $application->notes,
                ];
            }),
            'interviews' => $applicant->applications()->with('interviews')->get()->flatMap(function ($application) {
                return $application->interviews->map(function ($interview) {
                    return [
                        'id' => $interview->id,
                        'scheduled_at' => $interview->scheduled_at,
                        'type' => $interview->type,
                        'status' => $interview->status,
                        'feedback' => $interview->feedback,
                    ];
                });
            }),
            'exported_at' => now(),
        ];

        // Return JSON response for download
        return response()->json($exportData)
            ->header('Content-Disposition', 'attachment; filename="applicant_data_' . $applicant->id . '.json"')
            ->header('Content-Type', 'application/json');
    }

    private function getApplicantSettings($applicantId)
    {
        return Cache::remember("applicant_settings_{$applicantId}", 3600, function () {
            return [
                'email_notifications' => true,
                'job_alerts' => true,
                'application_updates' => true,
                'marketing_emails' => false,
                'interview_reminders' => true,
                'onboarding_updates' => true,
                'privacy_consent' => true,
                'data_processing_consent' => true,
                'timezone' => 'UTC',
                'language' => 'en',
            ];
        });
    }

    private function updateApplicantSettings($applicantId, $settings)
    {
        $currentSettings = $this->getApplicantSettings($applicantId);
        $updatedSettings = array_merge($currentSettings, $settings);

        Cache::put("applicant_settings_{$applicantId}", $updatedSettings, 3600);
    }
}

