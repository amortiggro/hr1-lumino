<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\PreBoardingTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PreBoardingController extends Controller
{
    public function index()
    {
        $preBoardingApplications = Application::with(['applicant', 'job'])
            ->where('status', 'pre_boarding')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $tasks = PreBoardingTask::with(['application.applicant'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $completedTasks = PreBoardingTask::with(['application.applicant'])
            ->where('status', 'verified')
            ->orderBy('verified_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.pre-boarding.index', compact('preBoardingApplications', 'tasks', 'completedTasks'));
    }

    public function show(Application $application)
    {
        $application->load(['applicant', 'job', 'preBoardingTasks']);

        return view('admin.pre-boarding.show', compact('application'));
    }

    public function createTask(Request $request, Application $application)
    {
        $request->validate([
            'task_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'document_required' => 'boolean'
        ]);

        PreBoardingTask::create([
            'application_id' => $application->id,
            'task_name' => $request->task_name,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Pre-boarding task created successfully!');
    }

    public function verifyTask(Request $request, PreBoardingTask $task)
    {
        $request->validate([
            'verification_notes' => 'nullable|string',
            'contract_signed' => 'boolean'
        ]);

        $task->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'verification_notes' => $request->verification_notes,
            'contract_signed' => $request->contract_signed ?? false,
            'contract_signed_at' => $request->contract_signed ? now() : null
        ]);

        // Check if all tasks are verified
        $allTasksVerified = $task->application->preBoardingTasks()
            ->where('status', '!=', 'verified')
            ->count() === 0;

        if ($allTasksVerified) {
            $task->application->update(['status' => 'orientation']);
        }

        return redirect()->back()->with('success', 'Task verified successfully!');
    }

    public function uploadDocument(Request $request, PreBoardingTask $task)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
        ]);

        $path = $request->file('document')->store('pre-boarding-documents', 'public');

        $task->update([
            'document_path' => $path,
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Document uploaded successfully!');
    }

    public function signContract(Request $request, PreBoardingTask $task)
    {
        $request->validate([
            'contract_signed' => 'required|boolean'
        ]);

        $task->update([
            'contract_signed' => $request->contract_signed,
            'contract_signed_at' => $request->contract_signed ? now() : null,
            'status' => $request->contract_signed ? 'completed' : 'pending'
        ]);

        return redirect()->back()->with('success', 'Contract signing status updated!');
    }

    public function bulkVerify(Request $request)
    {
        $request->validate([
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:pre_boarding_tasks,id'
        ]);

        $tasks = PreBoardingTask::whereIn('id', $request->task_ids);

        $tasks->update([
            'status' => 'verified',
            'verified_by' => auth()->id(),
            'verified_at' => now()
        ]);

        return redirect()->back()->with('success', 'Bulk verification completed successfully!');
    }

    public function downloadDocument(PreBoardingTask $task)
    {
        if (!$task->document_path) {
            return redirect()->back()->with('error', 'No document available for download.');
        }

        return Storage::disk('public')->download($task->document_path);
    }
}
