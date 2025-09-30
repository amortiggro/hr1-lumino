<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\InterviewEvaluation;
use App\Models\RequisitionToHire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RequisitionController extends Controller
{
    public function index()
    {
        $requisitions = RequisitionToHire::with(['application.applicant', 'application.job', 'interviewEvaluation'])
            ->where('hr_staff_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('hr-staff.requisitions.index', compact('requisitions'));
    }

    public function create(Request $request)
    {
        $applicationId = $request->get('application_id');
        $application = null;
        $feedback = null;

        if ($applicationId) {
            $application = Application::with(['applicant', 'job'])->findOrFail($applicationId);

            // Get positive feedback for this application from current HR staff
            $feedback = \App\Models\InterviewFeedback::whereHas('interview', function ($query) use ($applicationId) {
                $query->where('application_id', $applicationId);
            })
                ->where('hr_staff_id', Auth::id())
                ->where('recommendation', 'hire')
                ->first();
        }

        return view('hr-staff.requisitions.create', compact('application', 'feedback'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'recommendation' => 'required|in:hire,do_not_hire',
            'justification' => 'required|string|max:2000',
            'hr_notes' => 'nullable|string|max:2000',
            'salary_recommendation' => 'nullable|string|max:500',
            'proposed_start_date' => 'nullable|date|after:today',
        ]);

        try {
            DB::beginTransaction();

            $application = Application::findOrFail($request->application_id);

            // Get the positive feedback for this application
            $applicationId = $request->application_id;
            $feedback = \App\Models\InterviewFeedback::whereHas('interview', function ($query) use ($applicationId) {
                $query->where('application_id', $applicationId);
            })
                ->where('hr_staff_id', Auth::id())
                ->where('recommendation', 'hire')
                ->first();

            if (!$feedback) {
                throw new \Exception('No positive feedback found for this application. Please provide feedback with "hire" recommendation first.');
            }

            // Check if requisition already exists
            $existingRequisition = RequisitionToHire::where('application_id', $request->application_id)
                ->where('hr_staff_id', Auth::id())
                ->first();

            if ($existingRequisition) {
                throw new \Exception('A requisition already exists for this application.');
            }

            // Generate requisition number
            $requisition = new RequisitionToHire();
            $requisitionNumber = $requisition->generateRequisitionNumber();

            $requisition = RequisitionToHire::create([
                'application_id' => $request->application_id,
                'interview_evaluation_id' => null, // Not using InterviewEvaluation model
                'hr_staff_id' => Auth::id(),
                'applicant_id' => $application->applicant_id,
                'job_id' => $application->job_id,
                'requisition_number' => $requisitionNumber,
                'recommendation' => $request->recommendation,
                'justification' => $request->justification,
                'hr_notes' => $request->hr_notes,
                'proposed_start_date' => $request->proposed_start_date,
                'status' => 'pending',
                'submitted_at' => now()
            ]);

            // Update application status
            $application->markRequisitionSubmitted();

            DB::commit();

            return redirect()->route('hr-staff.requisitions.show', $requisition)
                ->with('success', 'Requisition to Hire submitted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create requisition: ' . $e->getMessage());
        }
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

        return view('hr-staff.requisitions.show', compact('requisition'));
    }

    public function edit(RequisitionToHire $requisition)
    {
        // Only allow editing if status is pending
        if ($requisition->status !== 'pending') {
            return redirect()->route('hr-staff.requisitions.show', $requisition)
                ->with('error', 'Cannot edit submitted requisition.');
        }

        $requisition->load(['application.applicant', 'application.job', 'interviewEvaluation']);

        return view('hr-staff.requisitions.edit', compact('requisition'));
    }

    public function update(Request $request, RequisitionToHire $requisition)
    {
        // Only allow updating if status is pending
        if ($requisition->status !== 'pending') {
            return redirect()->route('hr-staff.requisitions.show', $requisition)
                ->with('error', 'Cannot edit submitted requisition.');
        }

        $request->validate([
            'recommendation' => 'required|in:hire,do_not_hire',
            'justification' => 'required|string|max:2000',
            'hr_notes' => 'nullable|string|max:2000',
            'salary_recommendation' => 'nullable|string|max:500',
            'proposed_start_date' => 'nullable|date|after:today',
        ]);

        try {
            $requisition->update($request->all());

            return redirect()->route('hr-staff.requisitions.show', $requisition)
                ->with('success', 'Requisition updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update requisition: ' . $e->getMessage());
        }
    }

    public function submit(RequisitionToHire $requisition)
    {
        try {
            $requisition->markAsSubmitted();

            // Update application status
            $requisition->application->markUnderReview('admin');

            return redirect()->route('hr-staff.requisitions.show', $requisition)
                ->with('success', 'Requisition submitted for admin review!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to submit requisition: ' . $e->getMessage());
        }
    }

    public function destroy(RequisitionToHire $requisition)
    {
        // Only allow deletion if status is pending
        if ($requisition->status !== 'pending') {
            return redirect()->route('hr-staff.requisitions.index')
                ->with('error', 'Cannot delete submitted requisition.');
        }

        try {
            DB::beginTransaction();

            // Reset evaluation requisition flag
            $requisition->interviewEvaluation->update(['is_requisition_created' => false]);

            // Reset application status
            $requisition->application->markInterviewCompleted();

            $requisition->delete();

            DB::commit();

            return redirect()->route('hr-staff.requisitions.index')
                ->with('success', 'Requisition deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to delete requisition: ' . $e->getMessage());
        }
    }

    public function getPassedEvaluations()
    {
        $evaluations = InterviewEvaluation::with(['application.applicant', 'application.job'])
            ->where('hr_staff_id', Auth::id())
            ->where('recommendation', 'pass')
            ->where('status', 'submitted')
            ->where('is_requisition_created', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($evaluations);
    }
}