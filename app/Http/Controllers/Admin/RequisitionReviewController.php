<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RequisitionToHire;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequisitionReviewController extends Controller
{
    public function index()
    {
        $requisitions = RequisitionToHire::with([
            'application.applicant',
            'application.job',
            'interviewEvaluation',
            'hrStaff'
        ])
            ->whereIn('status', ['under_review', 'pending'])
            ->orderBy('submitted_at', 'asc')
            ->paginate(15);

        $stats = [
            'pending' => RequisitionToHire::where('status', 'pending')->count(),
            'under_review' => RequisitionToHire::where('status', 'under_review')->count(),
            'approved_today' => RequisitionToHire::where('status', 'approved')
                ->whereDate('reviewed_at', today())->count(),
            'declined_today' => RequisitionToHire::where('status', 'declined')
                ->whereDate('reviewed_at', today())->count(),
        ];

        return view('admin.requisition-reviews.index', compact('requisitions', 'stats'));
    }

    public function show(RequisitionToHire $requisition)
    {
        $requisition->load([
            'application.applicant',
            'application.job',
            'interviewEvaluation',
            'hrStaff',
            'reviewedBy'
        ]);

        return view('admin.requisition-reviews.show', compact('requisition'));
    }

    public function approve(Request $request, RequisitionToHire $requisition)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            $requisition->approve(Auth::id(), $request->admin_notes);

            // Trigger onboarding scheduler if available
            $this->triggerOnboardingScheduler($requisition->application);

            DB::commit();

            return redirect()->route('admin.requisition-reviews.index')
                ->with('success', 'Requisition approved! Applicant has been hired and onboarding process initiated.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to approve requisition: ' . $e->getMessage());
        }
    }

    public function decline(Request $request, RequisitionToHire $requisition)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            $requisition->decline(Auth::id(), $request->admin_notes);

            DB::commit();

            return redirect()->route('admin.requisition-reviews.index')
                ->with('success', 'Requisition declined. Applicant has been marked as not hired.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to decline requisition: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,decline',
            'requisition_ids' => 'required|array|min:1',
            'requisition_ids.*' => 'exists:requisition_to_hire,id',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            $requisitions = RequisitionToHire::whereIn('id', $request->requisition_ids)
                ->whereIn('status', ['under_review', 'pending'])
                ->get();

            $action = $request->action;
            $notes = $request->admin_notes;

            foreach ($requisitions as $requisition) {
                if ($action === 'approve') {
                    $requisition->approve(Auth::id(), $notes);
                    $this->triggerOnboardingScheduler($requisition->application);
                } else {
                    $requisition->decline(Auth::id(), $notes);
                }
            }

            DB::commit();

            $count = $requisitions->count();
            $actionText = $action === 'approve' ? 'approved' : 'declined';

            return redirect()->route('admin.requisition-reviews.index')
                ->with('success', "{$count} requisition(s) {$actionText} successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to process bulk action: ' . $e->getMessage());
        }
    }

    public function getRequisitionStats()
    {
        $stats = [
            'pending' => RequisitionToHire::where('status', 'pending')->count(),
            'under_review' => RequisitionToHire::where('status', 'under_review')->count(),
            'approved_this_week' => RequisitionToHire::where('status', 'approved')
                ->whereBetween('reviewed_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'declined_this_week' => RequisitionToHire::where('status', 'declined')
                ->whereBetween('reviewed_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'total_this_month' => RequisitionToHire::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        return response()->json($stats);
    }

    public function getRecentActivity()
    {
        $recentActivity = RequisitionToHire::with(['application.applicant', 'application.job'])
            ->whereNotNull('reviewed_at')
            ->orderBy('reviewed_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($requisition) {
                return [
                    'id' => $requisition->id,
                    'requisition_number' => $requisition->requisition_number,
                    'applicant_name' => $requisition->application->applicant->name ?? 'Unknown',
                    'job_title' => $requisition->application->job->title ?? 'Unknown',
                    'status' => $requisition->status,
                    'admin_decision' => $requisition->admin_decision,
                    'reviewed_at' => $requisition->reviewed_at->format('M d, Y H:i'),
                    'reviewed_by' => $requisition->reviewedBy->name ?? 'Unknown'
                ];
            });

        return response()->json($recentActivity);
    }

    private function triggerOnboardingScheduler(Application $application)
    {
        try {
            // Check if onboarding scheduler exists and trigger it
            if (class_exists('App\Services\OnboardingSchedulerService')) {
                $onboardingService = app('App\Services\OnboardingSchedulerService');
                $onboardingService->scheduleOnboarding($application);
            } else {
                // Log that onboarding scheduler is not available
                \Log::info("Onboarding scheduler not available for application {$application->id}");
            }
        } catch (\Exception $e) {
            \Log::error("Failed to trigger onboarding scheduler for application {$application->id}: " . $e->getMessage());
        }
    }
}