<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OnboardingSchedule;
use App\Models\OnboardingTask;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OnboardingSchedulerController extends Controller
{
    public function index()
    {
        $pendingApplications = Application::with(['applicant', 'job'])
            ->where('status', 'approved')
            ->whereDoesntHave('onboardingSchedules')
            ->orderBy('created_at', 'desc')
            ->get();

        $schedules = OnboardingSchedule::with(['application.applicant', 'application.job', 'scheduledBy', 'assignedHrStaff'])
            ->orderBy('start_date', 'asc')
            ->paginate(20);

        $hrStaff = User::where('role', 'hr_staff')->get();

        $stats = [
            'total_schedules' => OnboardingSchedule::count(),
            'pending_schedules' => OnboardingSchedule::where('status', 'pending')->count(),
            'active_schedules' => OnboardingSchedule::where('status', 'active')->count(),
            'ai_generated' => OnboardingSchedule::where('ai_generated', true)->count(),
            'conflicts' => OnboardingSchedule::where('conflicts_resolved', false)->count(),
            'completion_rate' => OnboardingSchedule::avg('completion_percentage') ?? 0
        ];

        return view('admin.onboarding-scheduler.index', compact('pendingApplications', 'schedules', 'hrStaff', 'stats'));
    }

    public function generateAiSchedule(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id'
        ]);

        $applications = Application::whereIn('id', $request->application_ids)
            ->where('status', 'approved')
            ->whereDoesntHave('onboardingSchedules')
            ->get();

        $scheduledCount = 0;
        $conflicts = [];

        foreach ($applications as $application) {
            $schedule = $this->generateAiScheduleForApplication($application);

            if ($schedule) {
                $scheduledCount++;

                // Check for conflicts
                $conflict = $this->checkScheduleConflicts($schedule);
                if ($conflict) {
                    $conflicts[] = $conflict;
                }
            }
        }

        $message = "AI generated {$scheduledCount} onboarding schedules successfully!";
        if (!empty($conflicts)) {
            $message .= " Found " . count($conflicts) . " potential conflicts.";
        }

        return redirect()->back()->with('success', $message);
    }

    public function manualSchedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'employee_name' => 'required|string|max:255',
            'start_date' => 'required|date|after:today',
            'duration_days' => 'required|integer|min:1|max:30',
            'assigned_hr_staff' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'onboarding_type' => 'required|in:standard,executive,remote,contractor',
            'notes' => 'nullable|string'
        ]);

        $application = Application::findOrFail($request->application_id);

        $schedule = OnboardingSchedule::create([
            'application_id' => $request->application_id,
            'employee_name' => $request->employee_name,
            'start_date' => $request->start_date,
            'end_date' => Carbon::parse($request->start_date)->addDays($request->duration_days),
            'duration_days' => $request->duration_days,
            'scheduled_by' => auth()->id(),
            'assigned_hr_staff' => $request->assigned_hr_staff,
            'ai_generated' => false,
            'priority' => $request->priority,
            'department' => $application->job->department ?? 'General',
            'position' => $application->job->title ?? 'Employee',
            'onboarding_type' => $request->onboarding_type,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        // Generate default tasks
        $this->generateDefaultTasks($schedule);

        return redirect()->back()->with('success', 'Onboarding schedule created manually!');
    }

    public function show(OnboardingSchedule $schedule)
    {
        $schedule->load(['application.applicant', 'application.job', 'scheduledBy', 'assignedHrStaff', 'onboardingTasks.assignedTo']);

        return view('admin.onboarding-scheduler.show', compact('schedule'));
    }

    public function update(Request $request, OnboardingSchedule $schedule)
    {
        $request->validate([
            'start_date' => 'required|date',
            'duration_days' => 'required|integer|min:1|max:30',
            'assigned_hr_staff' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,active,completed,cancelled',
            'notes' => 'nullable|string'
        ]);

        $schedule->update([
            'start_date' => $request->start_date,
            'end_date' => Carbon::parse($request->start_date)->addDays($request->duration_days),
            'duration_days' => $request->duration_days,
            'assigned_hr_staff' => $request->assigned_hr_staff,
            'priority' => $request->priority,
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Schedule updated successfully!');
    }

    public function resolveConflicts(Request $request, OnboardingSchedule $schedule)
    {
        $conflicts = $this->checkScheduleConflicts($schedule);

        if ($conflicts) {
            // Auto-resolve by adjusting schedule
            $newStartDate = $this->findNextAvailableSlot($schedule);
            $schedule->update([
                'start_date' => $newStartDate,
                'end_date' => Carbon::parse($newStartDate)->addDays($schedule->duration_days),
                'conflicts_resolved' => true
            ]);
        }

        return redirect()->back()->with('success', 'Schedule conflicts resolved!');
    }

    public function analytics()
    {
        $analytics = [
            'total_schedules' => OnboardingSchedule::count(),
            'ai_generated_percentage' => OnboardingSchedule::where('ai_generated', true)->count() / max(OnboardingSchedule::count(), 1) * 100,
            'average_duration' => OnboardingSchedule::avg('duration_days'),
            'completion_rate' => OnboardingSchedule::avg('completion_percentage'),
            'conflict_rate' => OnboardingSchedule::where('conflicts_resolved', false)->count() / max(OnboardingSchedule::count(), 1) * 100,
            'department_distribution' => OnboardingSchedule::select('department', DB::raw('count(*) as count'))
                ->groupBy('department')
                ->get(),
            'monthly_trend' => OnboardingSchedule::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as count'))
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->get()
        ];

        return view('admin.onboarding-scheduler.analytics', compact('analytics'));
    }

    private function generateAiScheduleForApplication($application)
    {
        // AI Logic for scheduling
        $startDate = $this->findOptimalStartDate($application);
        $duration = $this->calculateOptimalDuration($application);
        $hrStaff = $this->findAvailableHrStaff($startDate, $duration);

        if (!$hrStaff) {
            return null;
        }

        $schedule = OnboardingSchedule::create([
            'application_id' => $application->id,
            'employee_name' => $application->applicant->name,
            'start_date' => $startDate,
            'end_date' => $startDate->copy()->addDays($duration),
            'duration_days' => $duration,
            'scheduled_by' => auth()->id(),
            'assigned_hr_staff' => $hrStaff->id,
            'ai_generated' => true,
            'priority' => $this->determinePriority($application),
            'department' => $application->job->department ?? 'General',
            'position' => $application->job->title ?? 'Employee',
            'onboarding_type' => $this->determineOnboardingType($application),
            'status' => 'pending'
        ]);

        // Generate AI-optimized tasks
        $this->generateAiTasks($schedule);

        return $schedule;
    }

    private function findOptimalStartDate($application)
    {
        // AI logic: Consider availability date, HR staff workload, and company calendar
        $baseDate = $application->availability_date ?? Carbon::now()->addWeek();

        // Find next available Monday
        $startDate = Carbon::parse($baseDate);
        while ($startDate->isWeekend()) {
            $startDate->addDay();
        }

        // Check HR staff availability
        $availableDate = $this->findAvailableHrStaffDate($startDate);

        return $availableDate;
    }

    private function calculateOptimalDuration($application)
    {
        // AI logic: Consider position level, department, and experience
        $baseDuration = 5; // Standard 5 days

        // Adjust based on position
        if (str_contains(strtolower($application->job->title ?? ''), 'manager')) {
            $baseDuration += 2;
        }

        if (str_contains(strtolower($application->job->title ?? ''), 'executive')) {
            $baseDuration += 3;
        }

        // Adjust based on department
        $department = $application->job->department ?? '';
        if (in_array(strtolower($department), ['it', 'engineering', 'finance'])) {
            $baseDuration += 1;
        }

        return min($baseDuration, 15); // Cap at 15 days
    }

    private function findAvailableHrStaff($startDate, $duration)
    {
        // Find HR staff with least workload during the period
        $hrStaff = User::where('role', 'hr_staff')->get();

        $bestStaff = null;
        $minWorkload = PHP_INT_MAX;

        foreach ($hrStaff as $staff) {
            $workload = OnboardingSchedule::where('assigned_hr_staff', $staff->id)
                ->whereBetween('start_date', [$startDate, $startDate->copy()->addDays($duration)])
                ->count();

            if ($workload < $minWorkload) {
                $minWorkload = $workload;
                $bestStaff = $staff;
            }
        }

        return $bestStaff;
    }

    private function findAvailableHrStaffDate($startDate)
    {
        // Find next available date considering HR staff workload
        $date = $startDate->copy();

        for ($i = 0; $i < 30; $i++) {
            $workload = OnboardingSchedule::whereBetween('start_date', [$date, $date->copy()->addDays(5)])
                ->count();

            if ($workload < 3) { // Less than 3 concurrent schedules
                return $date;
            }

            $date->addDay();
        }

        return $startDate; // Fallback
    }

    private function determinePriority($application)
    {
        // AI logic for priority determination
        $urgency = 0;

        // Check job urgency
        if ($application->job->urgency ?? 'medium' === 'high') {
            $urgency += 2;
        }

        // Check position level
        if (str_contains(strtolower($application->job->title ?? ''), 'executive')) {
            $urgency += 3;
        } elseif (str_contains(strtolower($application->job->title ?? ''), 'manager')) {
            $urgency += 2;
        }

        if ($urgency >= 4)
            return 'urgent';
        if ($urgency >= 2)
            return 'high';
        return 'medium';
    }

    private function determineOnboardingType($application)
    {
        // AI logic for onboarding type
        $position = strtolower($application->job->title ?? '');

        if (str_contains($position, 'executive')) {
            return 'executive';
        }

        if (str_contains($position, 'remote') || str_contains($position, 'virtual')) {
            return 'remote';
        }

        if (str_contains($position, 'contract') || str_contains($position, 'temp')) {
            return 'contractor';
        }

        return 'standard';
    }

    private function generateDefaultTasks($schedule)
    {
        $defaultTasks = [
            [
                'name' => 'Welcome Meeting',
                'description' => 'Initial welcome meeting with HR and direct supervisor',
                'type' => 'meeting',
                'duration' => 60,
                'priority' => 'high'
            ],
            [
                'name' => 'Documentation Setup',
                'description' => 'Complete all required employment documentation',
                'type' => 'documentation',
                'duration' => 120,
                'priority' => 'high'
            ],
            [
                'name' => 'IT Setup',
                'description' => 'Computer, email, and system access setup',
                'type' => 'setup',
                'duration' => 90,
                'priority' => 'medium'
            ],
            [
                'name' => 'Company Orientation',
                'description' => 'Overview of company policies, culture, and procedures',
                'type' => 'training',
                'duration' => 180,
                'priority' => 'medium'
            ],
            [
                'name' => 'Department Introduction',
                'description' => 'Meet team members and understand department structure',
                'type' => 'meeting',
                'duration' => 120,
                'priority' => 'medium'
            ]
        ];

        foreach ($defaultTasks as $task) {
            OnboardingTask::create([
                'onboarding_schedule_id' => $schedule->id,
                'task_name' => $task['name'],
                'task_description' => $task['description'],
                'due_date' => $schedule->start_date->addDays(rand(0, $schedule->duration_days - 1)),
                'task_type' => $task['type'],
                'estimated_duration' => $task['duration'],
                'priority' => $task['priority'],
                'status' => 'pending'
            ]);
        }
    }

    private function generateAiTasks($schedule)
    {
        // AI-optimized task generation based on position and department
        $tasks = $this->generateDefaultTasks($schedule);

        // Add position-specific tasks
        if ($schedule->onboarding_type === 'executive') {
            OnboardingTask::create([
                'onboarding_schedule_id' => $schedule->id,
                'task_name' => 'Executive Briefing',
                'task_description' => 'Strategic overview and executive team introduction',
                'due_date' => $schedule->start_date->addDay(),
                'task_type' => 'meeting',
                'estimated_duration' => 240,
                'priority' => 'urgent',
                'status' => 'pending'
            ]);
        }

        if (str_contains(strtolower($schedule->department), 'it')) {
            OnboardingTask::create([
                'onboarding_schedule_id' => $schedule->id,
                'task_name' => 'Technical Training',
                'task_description' => 'System-specific training and access setup',
                'due_date' => $schedule->start_date->addDays(2),
                'task_type' => 'training',
                'estimated_duration' => 180,
                'priority' => 'high',
                'status' => 'pending'
            ]);
        }
    }

    private function checkScheduleConflicts($schedule)
    {
        // Check for overlapping schedules with same HR staff
        $conflict = OnboardingSchedule::where('assigned_hr_staff', $schedule->assigned_hr_staff)
            ->where('id', '!=', $schedule->id)
            ->where(function ($query) use ($schedule) {
                $query->whereBetween('start_date', [$schedule->start_date, $schedule->end_date])
                    ->orWhereBetween('end_date', [$schedule->start_date, $schedule->end_date])
                    ->orWhere(function ($q) use ($schedule) {
                        $q->where('start_date', '<=', $schedule->start_date)
                            ->where('end_date', '>=', $schedule->end_date);
                    });
            })
            ->first();

        return $conflict;
    }

    private function findNextAvailableSlot($schedule)
    {
        $currentDate = $schedule->start_date->copy();

        for ($i = 0; $i < 30; $i++) {
            $conflict = OnboardingSchedule::where('assigned_hr_staff', $schedule->assigned_hr_staff)
                ->where(function ($query) use ($currentDate, $schedule) {
                    $query->whereBetween('start_date', [$currentDate, $currentDate->copy()->addDays($schedule->duration_days)])
                        ->orWhereBetween('end_date', [$currentDate, $currentDate->copy()->addDays($schedule->duration_days)]);
                })
                ->first();

            if (!$conflict) {
                return $currentDate;
            }

            $currentDate->addDay();
        }

        return $schedule->start_date; // Fallback
    }
}


