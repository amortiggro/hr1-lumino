<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        // Build a simple notification feed from application status history and key timestamps
        $applications = Application::where('applicant_id', $applicant->id)
            ->with(['job'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $notifications = [];
        foreach ($applications as $app) {
            // From status_history array
            $history = $app->status_history ?? [];
            foreach ($history as $entry) {
                $notifications[] = [
                    'type' => 'status_update',
                    'title' => 'Application status changed',
                    'message' => "Your application for '{$app->job->title ?? 'a position'}' changed from ".ucfirst(str_replace('_',' ',$entry['from'] ?? '')) . " to " . ucfirst(str_replace('_',' ',$entry['to'] ?? '')),
                    'time' => $entry['changed_at'] ?? $app->updated_at?->toIso8601String(),
                    'application' => $app,
                ];
            }

            // Key milestones as notifications
            if ($app->interview_scheduled_at) {
                $notifications[] = [
                    'type' => 'interview',
                    'title' => 'Interview scheduled',
                    'message' => "Interview scheduled for '{$app->job->title ?? 'a position'}'",
                    'time' => $app->interview_scheduled_at->toIso8601String(),
                    'application' => $app,
                ];
            }
            if ($app->interview_completed_at) {
                $notifications[] = [
                    'type' => 'interview',
                    'title' => 'Interview completed',
                    'message' => "Interview completed for '{$app->job->title ?? 'a position'}'",
                    'time' => $app->interview_completed_at->toIso8601String(),
                    'application' => $app,
                ];
            }
            if ($app->requisition_submitted_at) {
                $notifications[] = [
                    'type' => 'requisition',
                    'title' => 'Requisition submitted',
                    'message' => "HR submitted a requisition to hire for '{$app->job->title ?? 'a position'}'",
                    'time' => $app->requisition_submitted_at->toIso8601String(),
                    'application' => $app,
                ];
            }
            if ($app->final_decision_at) {
                $notifications[] = [
                    'type' => 'decision',
                    'title' => $app->status === 'hired' ? 'Hired' : 'Not Hired',
                    'message' => $app->status === 'hired' ? "Congratulations! You've been hired for '{$app->job->title ?? 'a position'}'" : "We appreciate your interest. You were not selected for '{$app->job->title ?? 'a position'}'",
                    'time' => $app->final_decision_at->toIso8601String(),
                    'application' => $app,
                ];
            }
        }

        // Sort newest first by time (ISO strings or Carbon instances)
        usort($notifications, function ($a, $b) {
            return strtotime($b['time'] ?? '') <=> strtotime($a['time'] ?? '');
        });

        return view('applicant.notifications.index', compact('notifications'));
    }
}
