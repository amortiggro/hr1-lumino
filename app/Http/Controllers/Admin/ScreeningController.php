<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ScreeningResult;
use App\Models\User;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    public function index()
    {
        // Get applications that have been screened and can be forwarded
        $applications = Application::with(['applicant', 'job', 'screeningResults'])
            ->where(function ($query) {
                $query->where('status', 'screening')
                    ->orWhere('status', 'pending')
                    ->orWhere('status', 'under_review_admin')
                    ->orWhere('status', 'interview');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate screening statistics
        $stats = [
            'total_screened' => Application::whereHas('screeningResults')->count(),
            'pending_review' => Application::where('status', 'pending')->count(),
            'pending' => Application::where('status', 'pending')->count(),
            'passed' => Application::whereHas('screeningResults', function ($query) {
                $query->where('status', 'passed');
            })->count(),
            'failed' => Application::whereHas('screeningResults', function ($query) {
                $query->where('status', 'failed');
            })->count(),
            'forwarded' => Application::whereIn('status', ['under_review_admin', 'interview'])->count(),
        ];

        $hrStaff = User::where('role', 'hr_staff')->get();

        $recentScreenings = ScreeningResult::with(['application.applicant', 'hrStaff'])
            ->orderBy('screened_at', 'desc')
            ->limit(10)
            ->get();

        $pendingScreenings = Application::whereIn('status', ['screening', 'under_review_admin'])
            ->whereDoesntHave('screeningResults')
            ->count();

        return view('admin.screening.index', compact('applications', 'hrStaff', 'recentScreenings', 'pendingScreenings', 'stats'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'screeningResults.hrStaff']);

        return view('admin.screening.show', compact('application'));
    }

    public function showDetails(Application $application)
    {
        $application->load(['applicant', 'job', 'screeningResults.hrStaff']);

        // Return HTML content for the modal
        return view('admin.screening.details', compact('application'))->render();
    }

    public function assignToHrStaff(Request $request, Application $application)
    {
        $request->validate([
            'hr_staff_id' => 'required|exists:users,id'
        ]);

        $application->update([
            'assigned_hr_staff_id' => $request->hr_staff_id
        ]);

        return redirect()->back()->with('success', 'Application assigned to HR Staff for screening!');
    }

    public function bulkAssign(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id',
            'hr_staff_id' => 'required|exists:users,id'
        ]);

        $applications = Application::whereIn('id', $request->application_ids);
        $applications->update(['assigned_hr_staff_id' => $request->hr_staff_id]);

        return redirect()->back()->with('success', 'Bulk assignment completed!');
    }

    public function forwardToInterview(Application $application)
    {
        try {
            \DB::beginTransaction();

            // Create screening result if not exists
            if (!$application->screeningResults()->exists()) {
                ScreeningResult::create([
                    'applicant_id' => $application->applicant_id,
                    'application_id' => $application->id,
                    'hr_staff_id' => auth()->id(),
                    'status' => 'pass',
                    'overall_rating' => 85,
                    'screened_at' => now(),
                    'forwarded_to_admin' => true,
                    'notes' => 'Forwarded to interview stage'
                ]);
            } else {
                $application->screeningResults()->update([
                    'forwarded_to_admin' => true,
                    'status' => 'pass'
                ]);
            }

            // Update application status
            $application->update(['status' => 'interview']);

            \DB::commit();

            \Log::info("Application {$application->id} forwarded to interview stage successfully");

            // Return JSON response for AJAX requests
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Application forwarded to interview stage successfully!',
                    'application_id' => $application->id,
                    'status' => 'interview'
                ]);
            }

            return redirect()->back()->with('success', 'Application forwarded to interview stage!');

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error("Failed to forward application {$application->id} to interview: " . $e->getMessage());

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to forward application: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to forward application: ' . $e->getMessage());
        }
    }

    public function bulkForward(Request $request)
    {
        $request->validate([
            'application_ids' => 'required|array',
            'application_ids.*' => 'exists:applications,id'
        ]);

        $applications = Application::whereIn('id', $request->application_ids)
            ->where('status', 'screening');

        foreach ($applications->get() as $application) {
            $this->forwardToInterview($application);
        }

        return redirect()->back()->with('success', 'Bulk forwarding completed!');
    }

    public function createTestApplication()
    {
        // Create a test application for debugging
        $application = Application::create([
            'applicant_id' => 1, // Assuming applicant with ID 1 exists
            'job_id' => 1, // Assuming job with ID 1 exists
            'status' => 'pending',
            'applied_at' => now(),
        ]);

        // Create a screening result
        ScreeningResult::create([
            'applicant_id' => $application->applicant_id,
            'application_id' => $application->id,
            'hr_staff_id' => auth()->id(),
            'status' => 'pass',
            'overall_rating' => 85,
            'screened_at' => now(),
            'notes' => 'Test screening result',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Test application created successfully',
            'application_id' => $application->id
        ]);
    }

    public function getScreeningStats()
    {
        $totalScreening = Application::where('status', 'screening')->count();
        $assignedScreening = Application::where('status', 'screening')
            ->whereNotNull('assigned_hr_staff_id')
            ->count();
        $pendingScreening = Application::where('status', 'screening')
            ->whereNull('assigned_hr_staff_id')
            ->count();

        $hrStaffWorkload = User::where('role', 'hr_staff')
            ->withCount([
                'assignedApplications' => function ($query) {
                    $query->where('status', 'screening');
                }
            ])
            ->get();

        return response()->json([
            'total_screening' => $totalScreening,
            'assigned_screening' => $assignedScreening,
            'pending_screening' => $pendingScreening,
            'hr_staff_workload' => $hrStaffWorkload
        ]);
    }

    public function getHrStaffPerformance()
    {
        $hrStaff = User::where('role', 'hr_staff')
            ->with([
                'screeningResults' => function ($query) {
                    $query->where('screened_at', '>=', now()->subDays(30));
                }
            ])
            ->get();

        $performance = [];
        foreach ($hrStaff as $staff) {
            $totalScreenings = $staff->screeningResults->count();
            $passedScreenings = $staff->screeningResults->where('result', 'passed')->count();
            $forwardedScreenings = $staff->screeningResults->where('forwarded_to_admin', true)->count();

            $performance[] = [
                'hr_staff' => $staff->name,
                'total_screenings' => $totalScreenings,
                'passed_screenings' => $passedScreenings,
                'forwarded_screenings' => $forwardedScreenings,
                'pass_rate' => $totalScreenings > 0 ? round(($passedScreenings / $totalScreenings) * 100, 2) : 0
            ];
        }

        return response()->json($performance);
    }
}
