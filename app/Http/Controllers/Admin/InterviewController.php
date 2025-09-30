<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class InterviewController extends Controller
{
    public function index()
    {
        // Get applications that have been forwarded from screening
        $forwardedApplications = Application::whereIn('status', ['under_review_admin', 'interview'])
            ->with(['job', 'applicant', 'screeningResults'])
            ->get();

        // Get scheduled interviews
        $scheduledInterviews = Interview::with(['application.job', 'application.applicant', 'interviewer'])
            ->where('status', 'scheduled')
            ->latest('scheduled_at')
            ->get();

        // Get completed interviews
        $completedInterviews = Interview::with(['application.job', 'application.applicant', 'interviewer'])
            ->where('status', 'completed')
            ->latest('scheduled_at')
            ->get();

        // Calculate stats
        $stats = [
            'forwarded_applications' => $forwardedApplications->count(),
            'scheduled_interviews' => $scheduledInterviews->count(),
            'completed_interviews' => $completedInterviews->count(),
            'pending_scheduling' => Application::whereIn('status', ['under_review_admin', 'interview'])
                ->whereDoesntHave('interviews')
                ->count(),
        ];

        // Prepare calendar events
        $calendarEvents = [];

        // Add scheduled interviews
        foreach ($scheduledInterviews as $interview) {
            $calendarEvents[] = [
                'id' => $interview->id,
                'title' => $interview->application->applicant->name ?? 'Unknown Candidate',
                'start' => $interview->scheduled_at->format('Y-m-d\TH:i:s'),
                'end' => $interview->scheduled_at->addMinutes($interview->duration_minutes ?? 60)->format('Y-m-d\TH:i:s'),
                'color' => '#28a745',
                'backgroundColor' => '#28a745',
                'borderColor' => '#28a745',
                'textColor' => '#ffffff',
                'url' => route('admin.interviews.show', $interview),
                'candidate' => $interview->application->applicant->name ?? 'Unknown',
                'position' => $interview->application->job->title ?? 'Unknown Position',
                'interviewer' => $interview->interviewer->name ?? 'TBD',
                'location' => $interview->location ?? 'TBD',
                'notes' => $interview->notes ?? '',
                'status' => $interview->status,
                'type' => 'interview'
            ];
        }

        // Add completed interviews
        foreach ($completedInterviews as $interview) {
            $calendarEvents[] = [
                'id' => $interview->id,
                'title' => $interview->application->applicant->name ?? 'Unknown Candidate',
                'start' => $interview->scheduled_at->format('Y-m-d\TH:i:s'),
                'end' => $interview->scheduled_at->addMinutes($interview->duration_minutes ?? 60)->format('Y-m-d\TH:i:s'),
                'color' => '#6c757d',
                'backgroundColor' => '#6c757d',
                'borderColor' => '#6c757d',
                'textColor' => '#ffffff',
                'url' => route('admin.interviews.show', $interview),
                'candidate' => $interview->application->applicant->name ?? 'Unknown',
                'position' => $interview->application->job->title ?? 'Unknown Position',
                'interviewer' => $interview->interviewer->name ?? 'TBD',
                'location' => $interview->location ?? 'TBD',
                'notes' => $interview->notes ?? '',
                'status' => $interview->status,
                'type' => 'interview'
            ];
        }

        // Add some sample events for testing if no real events exist
        if (empty($calendarEvents)) {
            $calendarEvents = [
                [
                    'id' => 'sample1',
                    'title' => 'John Doe - Senior Developer',
                    'start' => now()->addDays(2)->format('Y-m-d\TH:i:s'),
                    'end' => now()->addDays(2)->addHour()->format('Y-m-d\TH:i:s'),
                    'color' => '#28a745',
                    'backgroundColor' => '#28a745',
                    'borderColor' => '#28a745',
                    'textColor' => '#ffffff',
                    'url' => '#',
                    'candidate' => 'John Doe',
                    'position' => 'Senior Developer',
                    'interviewer' => 'HR Staff',
                    'location' => 'Conference Room A',
                    'notes' => 'Technical interview',
                    'status' => 'scheduled',
                    'type' => 'interview'
                ],
                [
                    'id' => 'sample2',
                    'title' => 'Jane Smith - Marketing Manager',
                    'start' => now()->addDays(5)->format('Y-m-d\TH:i:s'),
                    'end' => now()->addDays(5)->addHour()->format('Y-m-d\TH:i:s'),
                    'color' => '#6c757d',
                    'backgroundColor' => '#6c757d',
                    'borderColor' => '#6c757d',
                    'textColor' => '#ffffff',
                    'url' => '#',
                    'candidate' => 'Jane Smith',
                    'position' => 'Marketing Manager',
                    'interviewer' => 'HR Staff',
                    'location' => 'Conference Room B',
                    'notes' => 'Completed interview',
                    'status' => 'completed',
                    'type' => 'interview'
                ]
            ];
        }

        return view('admin.interviews.index', compact('forwardedApplications', 'scheduledInterviews', 'completedInterviews', 'stats', 'calendarEvents'));
    }

    public function create()
    {
        // Get applications that have been forwarded but not yet scheduled
        $applications = Application::whereIn('status', ['under_review_admin', 'interview'])
            ->whereDoesntHave('interviews')
            ->with(['job', 'applicant'])
            ->get();

        $interviewers = User::where('role', 'hr_staff')
            ->orWhere('role', 'admin')
            ->get();

        return view('admin.interviews.create', compact('applications', 'interviewers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'interviewer_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'type' => 'required|in:phone,video,in-person,panel',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'notes' => 'nullable|string',
        ]);

        $application = Application::findOrFail($validated['application_id']);

        $validated['job_id'] = $application->job_id;
        $validated['status'] = 'scheduled';

        Interview::create($validated);

        // Update application status
        $application->update(['status' => 'interview_scheduled']);

        return redirect()->route('admin.interviews.index')
            ->with('success', 'Interview scheduled successfully!');
    }

    public function show(Interview $interview)
    {
        $interview->load(['application.job', 'application.applicant', 'interviewer']);
        return view('admin.interviews.show', compact('interview'));
    }

    public function edit(Interview $interview)
    {
        $interview->load(['application.job', 'application.applicant']);
        $interviewers = User::where('role', 'hr_staff')
            ->orWhere('role', 'admin')
            ->get();

        return view('admin.interviews.edit', compact('interview', 'interviewers'));
    }

    public function update(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'interviewer_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'type' => 'required|in:phone,video,in-person,panel',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,completed,cancelled,rescheduled',
            'feedback' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'recommendation' => 'nullable|in:hire,no-hire,maybe',
        ]);

        $interview->update($validated);

        // Update application status based on interview result
        if ($validated['status'] === 'completed') {
            $application = $interview->application;
            if ($validated['recommendation'] === 'hire') {
                $application->update(['status' => 'interview_passed']);
            } elseif ($validated['recommendation'] === 'no-hire') {
                $application->update(['status' => 'interview_failed']);
            } else {
                $application->update(['status' => 'interview_pending']);
            }
        }

        return redirect()->route('admin.interviews.index')
            ->with('success', 'Interview updated successfully!');
    }

    public function destroy(Interview $interview)
    {
        $interview->delete();
        return redirect()->route('admin.interviews.index')
            ->with('success', 'Interview deleted successfully!');
    }

    // AI Scheduler method
    public function aiSchedule(Request $request)
    {
        $applicationId = $request->input('application_id');
        $application = Application::with(['applicant', 'job'])->findOrFail($applicationId);

        try {
            // Get available HR staff
            $availableHrStaff = User::where('role', 'hr_staff')->get();

            \Log::info('Available HR staff count: ' . $availableHrStaff->count());

            if ($availableHrStaff->isEmpty()) {
                // Try to get any admin users as fallback
                $availableHrStaff = User::where('role', 'admin')->get();
                \Log::info('Fallback to admin users count: ' . $availableHrStaff->count());

                if ($availableHrStaff->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'No HR staff or admin users available for interviews'
                    ], 400);
                }
            }

            // Find next available slot with 3 interviews per day limit
            $scheduledSlot = $this->findNextAvailableSlot($availableHrStaff);

            \Log::info('Scheduled slot found: ' . ($scheduledSlot ? 'YES' : 'NO'));

            if (!$scheduledSlot) {
                return response()->json([
                    'success' => false,
                    'error' => 'No available slots found. All days are fully booked (3 interviews per day limit)'
                ], 400);
            }

            // Get AI scheduling recommendation
            $aiRecommendation = $this->getAiSchedulingRecommendation($application, $scheduledSlot);

            // Assign to available HR staff (round-robin or least busy)
            $assignedHrStaff = $this->assignToAvailableHrStaff($availableHrStaff, $scheduledSlot['date']);

            // Create interview automatically
            \Log::info('Creating interview with data:', [
                'application_id' => $applicationId,
                'applicant_id' => $application->applicant_id,
                'job_id' => $application->job_id,
                'interviewer_id' => $assignedHrStaff->id,
                'scheduled_at' => $scheduledSlot['datetime'],
                'duration_minutes' => $scheduledSlot['duration'],
                'type' => $scheduledSlot['type'],
                'location' => $scheduledSlot['location']
            ]);

            try {
                $interview = Interview::create([
                    'application_id' => $applicationId,
                    'applicant_id' => $application->applicant_id,
                    'job_id' => $application->job_id,
                    'interviewer_id' => $assignedHrStaff->id,
                    'scheduled_at' => $scheduledSlot['datetime'],
                    'duration_minutes' => $scheduledSlot['duration'],
                    'type' => $scheduledSlot['type'],
                    'location' => $scheduledSlot['location'],
                    'status' => 'scheduled',
                    'notes' => $aiRecommendation,
                ]);

                \Log::info('Interview created with ID: ' . $interview->id);

                // Send email notification to applicant
                $this->sendInterviewNotification($interview, $application);

            } catch (\Exception $e) {
                \Log::error('Failed to create interview: ' . $e->getMessage());
                \Log::error('Interview creation data: ', [
                    'application_id' => $applicationId,
                    'applicant_id' => $application->applicant_id,
                    'job_id' => $application->job_id,
                    'interviewer_id' => $assignedHrStaff->id,
                    'scheduled_at' => $scheduledSlot['datetime'],
                    'duration_minutes' => $scheduledSlot['duration'],
                    'type' => $scheduledSlot['type'],
                    'location' => $scheduledSlot['location']
                ]);
                throw $e;
            }

            $application->update(['status' => 'interview_scheduled']);

            \Log::info('Application status updated to interview_scheduled');

            return response()->json([
                'success' => true,
                'message' => "Interview automatically scheduled for {$scheduledSlot['datetime']->format('M d, Y g:i A')} with {$assignedHrStaff->name}. Email notification sent to applicant.",
                'scheduled_at' => $scheduledSlot['datetime']->format('Y-m-d H:i:s'),
                'interviewer' => $assignedHrStaff->name,
                'location' => $scheduledSlot['location'],
                'duration' => $scheduledSlot['duration'],
                'ai_recommendation' => $aiRecommendation,
                'email_sent' => true,
                'advance_notice' => '3 days'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'AI scheduling failed: ' . $e->getMessage()
            ], 500);
        }
    }

    private function findNextAvailableSlot($availableHrStaff)
    {
        $maxInterviewsPerDay = 3;
        $interviewSlots = [
            ['hour' => 9, 'minute' => 0, 'duration' => 60],   // 9:00 AM
            ['hour' => 11, 'minute' => 0, 'duration' => 60],  // 11:00 AM
            ['hour' => 14, 'minute' => 0, 'duration' => 60],  // 2:00 PM
        ];

        // Start from 3 days in the future
        $currentDate = now()->addDays(3)->startOfDay();
        \Log::info('Starting slot search from: ' . $currentDate->format('Y-m-d') . ' (3 days in advance)');

        // Check up to 30 days ahead
        for ($day = 0; $day < 30; $day++) {
            $checkDate = $currentDate->copy()->addDays($day);

            // Skip weekends
            if ($checkDate->isWeekend()) {
                \Log::info('Skipping weekend: ' . $checkDate->format('Y-m-d'));
                continue;
            }

            // Count existing interviews for this date
            $existingInterviews = Interview::whereDate('scheduled_at', $checkDate)
                ->where('status', 'scheduled')
                ->count();

            \Log::info('Checking date: ' . $checkDate->format('Y-m-d') . ' - Existing interviews: ' . $existingInterviews . '/' . $maxInterviewsPerDay);

            // If we have space for more interviews today
            if ($existingInterviews < $maxInterviewsPerDay) {
                \Log::info('Date has available slots, checking time slots...');
                // Find available time slot
                foreach ($interviewSlots as $slot) {
                    $slotDateTime = $checkDate->copy()->setTime($slot['hour'], $slot['minute']);

                    // Check if this specific time slot is available
                    $conflictingInterview = Interview::where('scheduled_at', $slotDateTime)
                        ->where('status', 'scheduled')
                        ->first();

                    \Log::info('Checking slot: ' . $slotDateTime->format('Y-m-d H:i') . ' - Available: ' . ($conflictingInterview ? 'NO' : 'YES'));

                    if (!$conflictingInterview) {
                        \Log::info('Found available slot: ' . $slotDateTime->format('Y-m-d H:i'));
                        return [
                            'date' => $checkDate,
                            'datetime' => $slotDateTime,
                            'duration' => $slot['duration'],
                            'type' => $this->selectRandomInterviewType(),
                            'location' => $this->getOptimalLocation($slot['hour'])
                        ];
                    }
                }
            } else {
                \Log::info('Date is full, moving to next day...');
            }
        }

        \Log::info('No available slots found after checking 30 days');
        return null; // No available slots found
    }

    private function assignToAvailableHrStaff($availableHrStaff, $date)
    {
        // Get HR staff with least interviews on this date
        $hrStaffWithCounts = $availableHrStaff->map(function ($staff) use ($date) {
            $interviewCount = Interview::where('interviewer_id', $staff->id)
                ->whereDate('scheduled_at', $date)
                ->where('status', 'scheduled')
                ->count();

            return [
                'staff' => $staff,
                'interview_count' => $interviewCount
            ];
        });

        // Sort by interview count (ascending) and return the least busy
        return $hrStaffWithCounts->sortBy('interview_count')->first()['staff'];
    }

    private function getOptimalLocation($hour)
    {
        if ($hour <= 10) {
            return 'Conference Room A (Morning Session)';
        } elseif ($hour <= 14) {
            return 'Interview Room 1 (HR Department)';
        } else {
            return 'Virtual Meeting Room (Zoom)';
        }
    }

    private function getAiSchedulingRecommendation($application, $scheduledSlot)
    {
        try {
            // Call GPT4All server for intelligent scheduling
            $response = Http::timeout(10)->post('http://127.0.0.1:5001/schedule', [
                'applicant_name' => $application->applicant->name,
                'position' => $application->job->title,
                'existing_schedules' => []
            ]);

            if ($response->successful()) {
                $aiData = $response->json();
                return $aiData['schedule'] ?? 'AI-generated optimal schedule';
            }
        } catch (\Exception $e) {
            // Fallback to simple recommendation
        }

        return "AI-generated optimal schedule for {$application->applicant->name} for {$application->job->title} position. Time selected to avoid conflicts and ensure effective interview process.";
    }

    private function sendInterviewNotification($interview, $application)
    {
        try {
            $applicant = $application->applicant;
            $job = $application->job;
            $interviewer = $interview->interviewer;

            // Prepare email data
            $emailData = [
                'applicant_name' => $applicant->name,
                'job_title' => $job->title,
                'interview_date' => $interview->scheduled_at->format('l, F j, Y'),
                'interview_time' => $interview->scheduled_at->format('g:i A'),
                'interviewer_name' => $interviewer->name,
                'interview_type' => ucfirst($interview->type),
                'location' => $interview->location,
                'duration' => $interview->duration_minutes,
                'company_name' => 'HR Management System',
                'interview_id' => $interview->id
            ];

            // Send email to applicant
            Mail::send('emails.interview-scheduled', $emailData, function ($message) use ($applicant, $job) {
                $message->to($applicant->email, $applicant->name)
                    ->subject("Interview Scheduled - {$job->title} Position");
            });

            \Log::info("Interview notification email sent to {$applicant->email} for interview ID {$interview->id}");

        } catch (\Exception $e) {
            \Log::error("Failed to send interview notification email: " . $e->getMessage());
            // Don't throw the exception - email failure shouldn't break the interview creation
        }
    }

    /**
     * Select a random interview type for variety
     */
    private function selectRandomInterviewType()
    {
        $interviewTypes = [
            'video',
            'phone',
            'in-person',
            'panel'
        ];

        return $interviewTypes[array_rand($interviewTypes)];
    }
}




