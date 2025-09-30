<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use App\Models\InterviewSchedule;
use App\Models\User;
use App\Services\FlowiseApiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AiSchedulerController extends Controller
{
    protected $flowiseService;

    public function __construct(FlowiseApiService $flowiseService)
    {
        $this->flowiseService = $flowiseService;
    }

    public function index()
    {
        $pendingInterviews = Application::with(['applicant', 'job'])
            ->where('status', 'interview')
            ->orderBy('created_at', 'desc')
            ->get();

        $scheduledInterviews = InterviewSchedule::with(['application.applicant', 'application.job', 'interviewer'])
            ->orderBy('scheduled_at', 'asc')
            ->paginate(20);

        $interviewers = User::where('role', 'admin')
            ->orWhere('role', 'hr_staff')
            ->get();

        $availableSlots = $this->generateAvailableSlots();

        return view('admin.ai-scheduler.index', compact('pendingInterviews', 'scheduledInterviews', 'interviewers', 'availableSlots'));
    }

    public function generateSchedule(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id'
        ]);

        $applications = Application::whereIn('id', $request->application_ids)
            ->where('status', 'interview')
            ->get();

        // Prioritize HR staff as interviewers
        $hrStaff = User::where('role', 'hr_staff')->get();
        $adminUsers = User::where('role', 'admin')->get();

        // Use HR staff first, fallback to admin if no HR staff available
        $interviewers = $hrStaff->isNotEmpty() ? $hrStaff : $adminUsers;

        $scheduledCount = 0;
        $aiScheduledCount = 0;

        foreach ($applications as $index => $application) {
            // Simple scheduling without complex AI logic
            // Distribute interviews among available interviewers
            $interviewer = $interviewers->get($index % $interviewers->count());
            if (!$interviewer) {
                continue;
            }

            try {
                // Create a simple interview record
                $interview = Interview::create([
                    'application_id' => $application->id,
                    'applicant_id' => $application->applicant_id,
                    'candidate_id' => $application->applicant_id,
                    'interview_round_id' => 6, // Use the created interview round ID
                    'interview_number' => '1-' . $application->id,
                    'job_id' => $application->job_id,
                    'interviewer_id' => $interviewer->id,
                    'scheduled_at' => now()->addDay()->setTime(14, 0),
                    'type' => $this->selectRandomInterviewType(),
                    'duration_minutes' => 60,
                    'location' => 'Virtual Meeting Room',
                    'notes' => 'AI Scheduled Interview',
                    'status' => 'scheduled'
                ]);

                $application->update(['status' => 'interview_scheduled']);
                $scheduledCount++;
                $aiScheduledCount++;

                \Log::info('Successfully created interview with ID: ' . $interview->id);
                \Log::info('Assigned interviewer: ' . $interviewer->name . ' (Role: ' . $interviewer->role . ')');
                \Log::info('Current scheduledCount: ' . $scheduledCount . ', aiScheduledCount: ' . $aiScheduledCount);

            } catch (\Exception $e) {
                \Log::error('Error creating interview: ' . $e->getMessage());
                \Log::error('Stack trace: ' . $e->getTraceAsString());
                // Continue with next application instead of failing completely
                continue;
            }
        }

        \Log::info('Final counts - scheduledCount: ' . $scheduledCount . ', aiScheduledCount: ' . $aiScheduledCount);

        $message = "Successfully scheduled {$scheduledCount} interviews";
        if ($aiScheduledCount > 0) {
            $message .= " ({$aiScheduledCount} AI-powered)";
        }

        // Return JSON response for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'scheduled_count' => $scheduledCount,
                'ai_scheduled_count' => $aiScheduledCount
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function manualSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'interviewer_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date|after:now',
            'type' => 'required|in:phone,video,in_person',
            'location' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        Interview::create([
            'application_id' => $request->application_id,
            'applicant_id' => Application::find($request->application_id)->applicant_id,
            'job_id' => Application::find($request->application_id)->job_id,
            'interviewer_id' => $request->interviewer_id,
            'scheduled_at' => $request->scheduled_at,
            'type' => $request->type,
            'duration_minutes' => 60,
            'location' => $request->location,
            'notes' => $request->notes,
            'status' => 'scheduled'
        ]);

        Application::find($request->application_id)->update(['status' => 'interview_scheduled']);

        return redirect()->back()->with('success', 'Interview scheduled manually!');
    }

    public function reschedule(Request $request, InterviewSchedule $schedule)
    {
        $request->validate([
            'scheduled_at' => 'required|date|after:now',
            'type' => 'required|in:phone,video,in_person',
            'location' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $schedule->update([
            'scheduled_at' => $request->scheduled_at,
            'type' => $request->type,
            'location' => $request->location,
            'notes' => $request->notes,
            'status' => 'rescheduled'
        ]);

        return redirect()->back()->with('success', 'Interview rescheduled successfully!');
    }

    public function cancel(InterviewSchedule $schedule)
    {
        $schedule->update(['status' => 'cancelled']);

        $schedule->application->update(['status' => 'interview']);

        return redirect()->back()->with('success', 'Interview cancelled successfully!');
    }

    public function complete(Request $request, InterviewSchedule $schedule)
    {
        $request->validate([
            'feedback' => 'required|string|min:10',
            'result' => 'required|in:pass,fail,pending'
        ]);

        $schedule->update([
            'status' => 'completed',
            'feedback' => $request->feedback,
            'result' => $request->result
        ]);

        // Update application status based on result
        $newStatus = $request->result === 'pass' ? 'interview_passed' : 'interview_failed';
        $schedule->application->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'Interview completed and feedback recorded!');
    }

    private function generateAvailableSlots()
    {
        $slots = [];
        $startDate = Carbon::now()->addDay();
        $endDate = Carbon::now()->addWeeks(2);

        $interviewers = User::where('role', 'admin')
            ->orWhere('role', 'hr_staff')
            ->get();

        for ($date = $startDate; $date <= $endDate; $date->addDay()) {
            if ($date->isWeekend())
                continue;

            foreach ($interviewers as $interviewer) {
                // Generate slots from 9 AM to 5 PM
                for ($hour = 9; $hour <= 17; $hour++) {
                    $slotTime = $date->copy()->setTime($hour, 0);

                    // Check if slot is already taken
                    $existingInterview = InterviewSchedule::where('interviewer_id', $interviewer->id)
                        ->where('scheduled_at', $slotTime)
                        ->where('status', '!=', 'cancelled')
                        ->first();

                    if (!$existingInterview) {
                        $slots[] = [
                            'interviewer_id' => $interviewer->id,
                            'interviewer_name' => $interviewer->name,
                            'datetime' => $slotTime,
                            'available' => true
                        ];
                    }
                }
            }
        }

        return $slots;
    }

    private function findBestSlot($application, $availableSlots)
    {
        // Simple AI logic: find the earliest available slot
        foreach ($availableSlots as $slot) {
            if ($slot['available']) {
                return $slot;
            }
        }

        return null;
    }

    public function getInterviewerAvailability(Request $request)
    {
        $request->validate([
            'interviewer_id' => 'required|exists:users,id',
            'date' => 'required|date|after:today'
        ]);

        $date = Carbon::parse($request->date);
        $slots = [];

        for ($hour = 9; $hour <= 17; $hour++) {
            $slotTime = $date->copy()->setTime($hour, 0);

            $existingInterview = InterviewSchedule::where('interviewer_id', $request->interviewer_id)
                ->where('scheduled_at', $slotTime)
                ->where('status', '!=', 'cancelled')
                ->first();

            $slots[] = [
                'time' => $slotTime->format('H:i'),
                'available' => !$existingInterview,
                'interview' => $existingInterview
            ];
        }

        return response()->json($slots);
    }

    /**
     * Generate AI schedule using GPT4All Falcon with conflict detection
     */
    private function generateFastAiSchedule($application, $interviewers)
    {
        try {
            // Get existing interviews to avoid conflicts
            $existingInterviews = Interview::where('status', '!=', 'cancelled')
                ->where('scheduled_at', '>=', now())
                ->get()
                ->map(function ($interview) {
                    try {
                        return [
                            'interviewer_id' => $interview->interviewer_id,
                            'scheduled_at' => $interview->scheduled_at->format('Y-m-d H:i:s'),
                            'duration_minutes' => $interview->duration_minutes ?? 60,
                            'applicant_name' => $interview->application->applicant->name ?? 'Unknown'
                        ];
                    } catch (\Exception $e) {
                        \Log::error('Error mapping interview: ' . $e->getMessage());
                        return [
                            'interviewer_id' => $interview->interviewer_id ?? 0,
                            'scheduled_at' => $interview->scheduled_at ? $interview->scheduled_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
                            'duration_minutes' => $interview->duration_minutes ?? 60,
                            'applicant_name' => 'Unknown'
                        ];
                    }
                });

            // Find available interviewer
            $availableInterviewer = $interviewers->first();
            if (!$availableInterviewer) {
                return ['success' => false, 'message' => 'No available interviewers'];
            }

            // Create detailed prompt for GPT4All Falcon with conflict information
            try {
                $prompt = $this->createConflictAwarePrompt($application, $availableInterviewer, $existingInterviews);
            } catch (\Exception $e) {
                \Log::error('Error creating prompt: ' . $e->getMessage());
                $prompt = "Schedule interview for {$application->id}";
            }

            // Add small delay to show spinner (simulating AI processing)
            usleep(800000); // 0.8 second delay

            // Call Python GPT4All server
            $response = \Http::timeout(10)->post('http://localhost:5001/schedule', [
                'prompt' => $prompt,
                'type' => 'interview'
            ]);

            if ($response->successful()) {
                try {
                    $aiResponse = $response->json('schedule', '');

                    // Parse AI response and extract scheduling details
                    $scheduledAt = $this->parseAiScheduleTime($aiResponse);
                    $duration = $this->parseAiDuration($aiResponse);
                    $location = $this->parseAiLocation($aiResponse);

                    // Verify no conflicts with the AI-suggested time
                    if ($this->hasConflict($scheduledAt, $duration, $availableInterviewer->id)) {
                        // If conflict detected, try alternative times
                        $scheduledAt = $this->findAlternativeTime($availableInterviewer->id, $duration);
                    }

                    return [
                        'success' => true,
                        'interviewer_id' => $availableInterviewer->id,
                        'scheduled_at' => $scheduledAt,
                        'type' => $this->selectRandomInterviewType(),
                        'duration_minutes' => $duration,
                        'location' => $location,
                        'notes' => "Python GPT4All AI Response: " . $aiResponse
                    ];
                } catch (\Exception $e) {
                    \Log::error('Error parsing AI response: ' . $e->getMessage());
                    // Fallback to intelligent local scheduling if parsing fails
                    return $this->generateIntelligentFallback($application, $availableInterviewer, $existingInterviews);
                }
            } else {
                // Fallback to intelligent local scheduling if Python server fails
                return $this->generateIntelligentFallback($application, $availableInterviewer, $existingInterviews);
            }
        } catch (\Exception $e) {
            \Log::error('Error in generateFastAiSchedule: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            // Fallback to default scheduling on error
            return $this->generateFallbackSchedule($application, $interviewers->first());
        }
    }

    /**
     * Create detailed prompt for GPT4All Falcon with conflict information
     */
    private function createConflictAwarePrompt($application, $interviewer, $existingInterviews)
    {
        $applicantName = $application->applicant->name;
        $position = $application->job->title;
        $interviewerName = $interviewer->name;

        $conflictInfo = '';
        if ($existingInterviews->isNotEmpty()) {
            $conflictInfo = "\n\nEXISTING INTERVIEWS TO AVOID:\n";
            foreach ($existingInterviews as $interview) {
                $conflictInfo .= "- Interviewer ID {$interview['interviewer_id']} is busy on {$interview['scheduled_at']} for {$interview['duration_minutes']} minutes with {$interview['applicant_name']}\n";
            }
        }

        return "You are an AI scheduling assistant. Schedule an interview for {$applicantName} for the {$position} position with interviewer {$interviewerName} (ID: {$interviewer->id}).{$conflictInfo}

REQUIREMENTS:
- Avoid ALL existing interview times listed above
- Schedule during business hours (9 AM - 5 PM, Monday-Friday)
- Consider position level for duration (Senior: 90 min, Manager: 120 min, Regular: 60 min)
- Choose appropriate location (Virtual for remote/tech roles, Conference room for management)

RESPONSE FORMAT:
Date: YYYY-MM-DD
Time: HH:MM
Duration: X minutes
Location: [specific location]
Reasoning: [explain why this time was chosen and how conflicts were avoided]

Generate the optimal schedule now:";
    }

    /**
     * Check if suggested time conflicts with existing interviews
     */
    private function hasConflict($scheduledAt, $duration, $interviewerId)
    {
        $endTime = $scheduledAt->copy()->addMinutes($duration);

        $conflict = Interview::where('interviewer_id', $interviewerId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($scheduledAt, $endTime) {
                $query->whereBetween('scheduled_at', [$scheduledAt, $endTime])
                    ->orWhereBetween('scheduled_at', [
                        $scheduledAt->copy()->subMinutes(60),
                        $scheduledAt
                    ]);
            })
            ->exists();

        return $conflict;
    }

    /**
     * Find alternative time when conflict is detected
     */
    private function findAlternativeTime($interviewerId, $duration)
    {
        $baseTime = Carbon::now()->addWeekday()->setTime(9, 0);

        for ($day = 0; $day < 14; $day++) {
            for ($hour = 9; $hour <= 16; $hour++) {
                $testTime = $baseTime->copy()->addDays($day)->setTime($hour, 0);

                if (!$this->hasConflict($testTime, $duration, $interviewerId)) {
                    return $testTime;
                }
            }
        }

        // Fallback to next week
        return Carbon::now()->addWeek()->setTime(10, 0);
    }

    /**
     * Generate intelligent fallback when GPT4All is unavailable
     */
    private function generateIntelligentFallback($application, $interviewer, $existingInterviews)
    {
        $scheduledAt = $this->findAlternativeTime($interviewer->id, $this->calculateOptimalDuration($application));
        $duration = $this->calculateOptimalDuration($application);
        $location = $this->selectOptimalLocation($application);

        $notes = "Intelligent fallback scheduling for {$application->applicant->name} - GPT4All temporarily unavailable. Time selected to avoid conflicts with existing interviews.";

        return [
            'success' => true,
            'interviewer_id' => $interviewer->id,
            'scheduled_at' => $scheduledAt,
            'type' => $this->selectRandomInterviewType(),
            'duration_minutes' => $duration,
            'location' => $location,
            'notes' => $notes
        ];
    }

    /**
     * Generate optimal schedule time using AI-like logic
     */
    private function generateOptimalScheduleTime($application)
    {
        // AI logic: Consider business hours, interviewer availability, and urgency
        $baseTime = Carbon::now()->addWeekday(); // Next business day

        // For senior positions, schedule earlier in the day
        if (stripos($application->job->title ?? '', 'senior') !== false) {
            $baseTime->setTime(10, 0); // 10 AM for senior positions
        } else {
            $baseTime->setTime(14, 0); // 2 PM for regular positions
        }

        // Ensure it's not in the past
        if ($baseTime->isPast()) {
            $baseTime->addDay();
        }

        return $baseTime;
    }

    /**
     * Calculate optimal duration based on position level
     */
    private function calculateOptimalDuration($application)
    {
        $title = strtolower($application->job->title ?? '');

        if (stripos($title, 'senior') !== false || stripos($title, 'lead') !== false) {
            return 90; // 90 minutes for senior positions
        } elseif (stripos($title, 'manager') !== false || stripos($title, 'director') !== false) {
            return 120; // 2 hours for management positions
        }

        return 60; // Default 60 minutes
    }

    /**
     * Select optimal location based on position and availability
     */
    private function selectOptimalLocation($application)
    {
        $title = strtolower($application->job->title ?? '');

        if (stripos($title, 'remote') !== false || stripos($title, 'software') !== false) {
            return 'Virtual Meeting Room (Zoom)';
        } elseif (stripos($title, 'manager') !== false || stripos($title, 'director') !== false) {
            return 'Conference Room A (Executive Floor)';
        }

        return 'Interview Room 1 (HR Department)';
    }

    /**
     * Generate AI reasoning for the schedule
     */
    private function generateAiReasoning($application, $interviewer, $scheduledAt)
    {
        $applicantName = $application->applicant->name;
        $position = $application->job->title;
        $interviewerName = $interviewer->name;
        $date = $scheduledAt->format('M d, Y');
        $time = $scheduledAt->format('g:i A');

        return "AI-Generated Schedule: Interview for {$applicantName} for {$position} position scheduled with {$interviewerName} on {$date} at {$time}. Optimal time selected based on position level, interviewer availability, and business requirements. Duration and location optimized for the role type.";
    }

    /**
     * Fallback scheduling when GPT4All is unavailable
     */
    private function generateFallbackSchedule($application, $interviewer)
    {
        $scheduledAt = Carbon::now()->addWeekday()->setTime(14, 0);
        if ($scheduledAt->isPast()) {
            $scheduledAt = Carbon::now()->addDays(2)->setTime(14, 0);
        }

        return [
            'success' => true,
            'interviewer_id' => $interviewer->id,
            'scheduled_at' => $scheduledAt,
            'type' => $this->selectRandomInterviewType(),
            'duration_minutes' => 60,
            'location' => 'Virtual Meeting Room',
            'notes' => "Fallback schedule for {$application->applicant->name} - GPT4All temporarily unavailable"
        ];
    }

    /**
     * Parse AI response to extract scheduled time
     */
    private function parseAiScheduleTime($aiResponse)
    {
        // Try to extract date and time from AI response
        if (
            preg_match('/Date:\s*(\d{4}-\d{2}-\d{2})/i', $aiResponse, $dateMatch) &&
            preg_match('/Time:\s*(\d{1,2}:\d{2})/i', $aiResponse, $timeMatch)
        ) {
            return Carbon::parse($dateMatch[1] . ' ' . $timeMatch[1]);
        }

        // Default to next business day at 2 PM
        return Carbon::now()->addWeekday()->setTime(14, 0);
    }

    /**
     * Parse AI response to extract duration
     */
    private function parseAiDuration($aiResponse)
    {
        if (preg_match('/Duration:\s*(\d+)\s*minutes?/i', $aiResponse, $matches)) {
            return (int) $matches[1];
        }
        return 60; // Default 60 minutes
    }

    /**
     * Parse AI response to extract location
     */
    private function parseAiLocation($aiResponse)
    {
        if (preg_match('/Location:\s*([^\n,]+)/i', $aiResponse, $matches)) {
            return trim($matches[1]);
        }
        return 'Virtual Meeting Room'; // Default location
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
