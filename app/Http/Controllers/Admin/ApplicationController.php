<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use App\Models\HiringDecision;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['job', 'applicant', 'reviewedBy'])
            ->latest('created_at')
            ->paginate(15);

        return view('admin.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        $application->load(['job', 'applicant', 'interviews.interviewer']);
        $users = User::where('role', '!=', 'applicant')->get();
        return view('admin.applications.show', compact('application', 'users'));
    }

    public function edit(Application $application)
    {
        $application->load(['job', 'applicant']);
        return view('admin.applications.edit', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,shortlisted,rejected,interviewed,offered,hired',
            'notes' => 'nullable|string',
        ]);

        $validated['reviewed_by'] = auth()->id();
        $validated['reviewed_at'] = now();

        $application->update($validated);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Application updated successfully!');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('admin.applications.index')
            ->with('success', 'Application deleted successfully!');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'status' => 'required|in:pending,shortlisted,rejected,interviewed,offered,hired',
        ]);

        Application::whereIn('id', $validated['application_ids'])
            ->update([
                'status' => $validated['status'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Applications updated successfully!');
    }

    public function assign(Request $request, Application $application)
    {
        $validated = $request->validate([
            'recruiter_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        try {
            $application->update([
                'assigned_to' => $validated['recruiter_id'],
                'notes' => $validated['notes'] ?? $application->notes,
                'status' => 'under_review',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application assigned successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error assigning application: ' . $e->getMessage()
            ], 500);
        }
    }

    public function validate(Request $request, Application $application)
    {
        $validated = $request->validate([
            'is_valid' => 'required|boolean',
            'validation_notes' => 'nullable|string',
        ]);

        $application->update([
            'is_valid' => $validated['is_valid'],
            'validation_notes' => $validated['validation_notes'],
            'validated_by' => auth()->id(),
            'validated_at' => now(),
        ]);

        return redirect()->route('admin.applications.show', $application)
            ->with('success', 'Application validation updated!');
    }

    public function getDocuments(Application $application)
    {
        try {
            $application->load(['applicant', 'job']);

            return response()->json([
                'success' => true,
                'application' => [
                    'id' => $application->id,
                    'application_number' => $application->application_number,
                    'first_name' => $application->first_name,
                    'last_name' => $application->last_name,
                    'email' => $application->email,
                    'phone' => $application->phone,
                    'position_applied' => $application->position_applied,
                    'cover_letter' => $application->cover_letter,
                    'resume_path' => $application->resume_path,
                    'status' => $application->status,
                    'applied_at' => $application->applied_at,
                    'notes' => $application->notes,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading application documents: ' . $e->getMessage()
            ], 500);
        }
    }

    // Compliance Management
    public function compliance()
    {
        return view('admin.compliance.index');
    }

    // Approvals Management
    public function approvals()
    {
        return view('admin.approvals.index');
    }

    // Onboarding Management
    public function preBoarding()
    {
        return view('admin.onboarding.pre-boarding');
    }

    public function scheduler()
    {
        return view('admin.onboarding.scheduler');
    }

    public function orientation()
    {
        return view('admin.onboarding.orientation');
    }

    // Performance Management
    public function probationGoals()
    {
        return view('admin.performance.probation-goals');
    }

    public function performanceMonitoring()
    {
        return view('admin.performance.performance-monitoring');
    }

    public function probationReview()
    {
        return view('admin.performance.probation-review');
    }

    // Social Recognition
    public function milestoneBadges()
    {
        // Sample badges data - replace with actual data from your database
        $badges = collect([
            [
                'id' => 1,
                'name' => 'First Week Complete',
                'description' => 'Successfully completed first week of employment',
                'icon' => 'fe fe-calendar',
                'color' => 'primary',
                'awarded_count' => 15,
                'is_active' => true
            ],
            [
                'id' => 2,
                'name' => 'Team Player',
                'description' => 'Demonstrated excellent teamwork skills',
                'icon' => 'fe fe-users',
                'color' => 'success',
                'awarded_count' => 8,
                'is_active' => true
            ],
            [
                'id' => 3,
                'name' => 'Innovation Champion',
                'description' => 'Contributed innovative ideas to the team',
                'icon' => 'fe fe-lightbulb',
                'color' => 'warning',
                'awarded_count' => 3,
                'is_active' => true
            ],
            [
                'id' => 4,
                'name' => 'Customer Service Star',
                'description' => 'Exceeded customer service expectations',
                'icon' => 'fe fe-star',
                'color' => 'info',
                'awarded_count' => 12,
                'is_active' => true
            ],
            [
                'id' => 5,
                'name' => 'Safety First',
                'description' => 'Maintained perfect safety record',
                'icon' => 'fe fe-shield',
                'color' => 'danger',
                'awarded_count' => 6,
                'is_active' => true
            ],
            [
                'id' => 6,
                'name' => 'Mentor',
                'description' => 'Successfully mentored new team members',
                'icon' => 'fe fe-user-plus',
                'color' => 'secondary',
                'awarded_count' => 4,
                'is_active' => true
            ]
        ]);

        // Sample users data for dropdowns
        $users = collect([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Smith'],
            ['id' => 3, 'name' => 'Mike Johnson'],
            ['id' => 4, 'name' => 'Sarah Wilson'],
            ['id' => 5, 'name' => 'Emily Davis'],
            ['id' => 6, 'name' => 'Tom Brown'],
            ['id' => 7, 'name' => 'Lisa Anderson'],
            ['id' => 8, 'name' => 'David Miller']
        ]);

        return view('admin.social-recognition.milestone-badges.index', compact('badges', 'users'));
    }

    public function peerRecognition()
    {
        // Sample data for peer recognition
        $stats = [
            'total_recognitions' => 24,
            'approved_recognitions' => 18,
            'pending_recognitions' => 6,
            'active_users' => 12
        ];

        $recognitions = collect([
            [
                'id' => 1,
                'sender' => ['name' => 'John Doe'],
                'recipient' => ['name' => 'Jane Smith'],
                'status' => 'approved',
                'message' => 'Great teamwork on the project!',
                'created_at' => now()->subDays(2)
            ],
            [
                'id' => 2,
                'sender' => ['name' => 'Mike Johnson'],
                'recipient' => ['name' => 'Sarah Wilson'],
                'status' => 'pending',
                'message' => 'Excellent customer service skills!',
                'created_at' => now()->subDays(1)
            ],
            [
                'id' => 3,
                'sender' => ['name' => 'Emily Davis'],
                'recipient' => ['name' => 'Tom Brown'],
                'status' => 'approved',
                'message' => 'Outstanding problem-solving abilities!',
                'created_at' => now()->subDays(3)
            ]
        ]);

        // Sample users data for dropdowns
        $users = collect([
            ['id' => 1, 'name' => 'John Doe'],
            ['id' => 2, 'name' => 'Jane Smith'],
            ['id' => 3, 'name' => 'Mike Johnson'],
            ['id' => 4, 'name' => 'Sarah Wilson'],
            ['id' => 5, 'name' => 'Emily Davis'],
            ['id' => 6, 'name' => 'Tom Brown'],
            ['id' => 7, 'name' => 'Lisa Anderson'],
            ['id' => 8, 'name' => 'David Miller']
        ]);

        return view('admin.social-recognition.peer-recognition.index', compact('stats', 'recognitions', 'users'));
    }

    public function socialAnalytics()
    {
        // Sample data for social analytics
        $stats = [
            'total_badges' => 8,
            'total_badges_earned' => 24,
            'pending_recognitions' => 5,
            'approved_recognitions' => 19
        ];

        $topRecognizedUsers = collect([
            [
                'id' => 1,
                'name' => 'Jane Smith',
                'received_recognitions_count' => 8
            ],
            [
                'id' => 2,
                'name' => 'John Doe',
                'received_recognitions_count' => 6
            ],
            [
                'id' => 3,
                'name' => 'Mike Johnson',
                'received_recognitions_count' => 5
            ]
        ]);

        $badgeStats = collect([
            [
                'id' => 1,
                'name' => 'Team Player',
                'awarded_count' => 12,
                'color' => 'success'
            ],
            [
                'id' => 2,
                'name' => 'Innovation Champion',
                'awarded_count' => 8,
                'color' => 'warning'
            ],
            [
                'id' => 3,
                'name' => 'Customer Service Star',
                'awarded_count' => 15,
                'color' => 'info'
            ]
        ]);

        return view('admin.social-recognition.analytics.index', compact('stats', 'topRecognizedUsers', 'badgeStats'));
    }

    // Social Recognition CRUD Methods
    public function storeMilestoneBadge(Request $request)
    {
        // Handle milestone badge creation
        return response()->json(['success' => true, 'message' => 'Badge created successfully']);
    }

    public function updateMilestoneBadge(Request $request, $badge)
    {
        // Handle milestone badge update
        return response()->json(['success' => true, 'message' => 'Badge updated successfully']);
    }

    public function deleteMilestoneBadge($badge)
    {
        // Handle milestone badge deletion
        return response()->json(['success' => true, 'message' => 'Badge deleted successfully']);
    }

    public function editMilestoneBadge($badge)
    {
        // Handle milestone badge editing
        return response()->json(['success' => true, 'badge' => ['id' => $badge, 'name' => 'Sample Badge']]);
    }

    public function applyBadgeTemplate($type)
    {
        // Handle badge template application
        return response()->json(['success' => true, 'message' => 'Template applied successfully']);
    }

    public function updateBadgeSettings(Request $request)
    {
        // Handle badge settings update
        return response()->json(['success' => true, 'message' => 'Settings updated successfully']);
    }

    public function manualAssignBadge(Request $request)
    {
        // Handle manual badge assignment
        return response()->json(['success' => true, 'message' => 'Badge assigned successfully']);
    }

    public function approveRecognition($recognition)
    {
        // Handle recognition approval
        return response()->json(['success' => true, 'message' => 'Recognition approved successfully']);
    }

    public function deleteRecognition($recognition)
    {
        // Handle recognition deletion
        return response()->json(['success' => true, 'message' => 'Recognition deleted successfully']);
    }

    // Additional missing methods
    public function csvUpload()
    {
        return view('admin.applications.csv-upload');
    }

    public function ingestionChannels()
    {
        return view('admin.applications.ingestion-channels');
    }

    public function resourceAllocation()
    {
        $stats = [
            'total_applications' => 156,
            'pending_allocation' => 24,
            'allocated' => 132,
            'active_recruiters' => 8
        ];

        return view('admin.resource-allocation.index', compact('stats'));
    }

    public function trainingTracking()
    {
        return view('admin.onboarding.training-tracking');
    }

    public function logHiringDecision(Request $request, $approval)
    {
        // Handle hiring decision logging
        return redirect()->route('admin.approvals.index')
            ->with('success', 'Hiring decision logged successfully!');
    }

    public function storePeerRecognition(Request $request)
    {
        // Handle peer recognition storage
        return redirect()->route('admin.social-recognition.peer-recognition.index')
            ->with('success', 'Peer recognition stored successfully!');
    }

    public function showTrainingProgram($program)
    {
        return view('admin.training-management.training-programs.show', compact('program'));
    }

    public function trainingProgress()
    {
        return view('admin.training-management.training-progress');
    }

    public function showTemplate($template)
    {
        return view('admin.job-templates.show', compact('template'));
    }

    // AI Scheduler
    public function aiScheduler()
    {
        return view('admin.ai-scheduler.index');
    }

    // Onboarding Scheduler
    public function onboardingScheduler()
    {
        return view('admin.onboarding-scheduler.index');
    }

    // Hiring Decisions
    public function hiringDecisions()
    {
        // Get applications that are ready for hiring decisions (requisitions submitted)
        $applications = Application::with(['applicant', 'job', 'requisitions'])
            ->whereIn('status', ['requisition_submitted', 'under_review_admin'])
            ->orderBy('requisition_submitted_at', 'desc')
            ->paginate(12);

        // Get statistics
        $stats = [
            'approved' => Application::where('status', 'hired')->count(),
            'denied' => Application::where('status', 'not_hired')->count(),
            'pending' => Application::whereIn('status', ['requisition_submitted', 'under_review_admin'])->count(),
            'total' => Application::whereIn('status', ['requisition_submitted', 'under_review_admin', 'hired', 'not_hired'])->count(),
        ];

        // Recent hiring decisions table data
        $decisions = HiringDecision::with(['application.applicant', 'application.job', 'admin'])
            ->orderBy('decision_date', 'desc')
            ->paginate(10);

        return view('admin.hiring-decisions.index', compact('applications', 'stats', 'decisions'));
    }

    // Settings
    public function settings()
    {
        return view('admin.settings.index');
    }

    // Candidate Profiles
    public function candidateProfiles()
    {
        $candidates = \App\Models\CandidateProfile::with(['user'])
            ->orderBy('overall_rank', 'desc')
            ->get();

        $topCandidates = \App\Models\CandidateProfile::with(['user'])
            ->orderBy('overall_rank', 'desc')
            ->limit(10)
            ->get();

        $hrStaff = \App\Models\User::where('role', 'hr_staff')->get();

        return view('admin.candidate-profiles.index', compact('candidates', 'topCandidates', 'hrStaff'));
    }
}
