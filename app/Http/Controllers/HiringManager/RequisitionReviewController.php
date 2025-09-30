<?php

namespace App\Http\Controllers\HiringManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobRequisitionRequest;
use App\Models\JobRequisitionComment;

class RequisitionReviewController extends Controller
{
    public function index()
    {
        $requisitions = JobRequisitionRequest::with(['hrStaff'])
            ->where('status', 'pending')
            ->orderBy('submitted_at', 'asc')
            ->paginate(15);

        return view('hiring-manager.requisitions.index', compact('requisitions'));
    }

    public function show(JobRequisitionRequest $requisition)
    {
        $requisition->load(['hrStaff']);
        $comments = JobRequisitionComment::with('user')
            ->where('job_requisition_request_id', $requisition->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('hiring-manager.requisitions.show', compact('requisition', 'comments'));
    }

    public function addComment(Request $request, JobRequisitionRequest $requisition)
    {
        $request->validate([
            'comment' => 'required|string|max:3000',
        ]);

        JobRequisitionComment::create([
            'job_requisition_request_id' => $requisition->id,
            'user_id' => Auth::id(),
            'role' => 'hiring_manager',
            'comment' => $request->comment,
        ]);

        return redirect()->route('hiring-manager.requisitions.show', $requisition)
            ->with('success', 'Comment added');
    }

    public function forwardToAdmin(Request $request, JobRequisitionRequest $requisition)
    {
        $data = $request->validate([
            'hm_comments' => 'nullable|string|max:5000',
            'hm_recommendation' => 'required|in:proceed,hold,revise,reject',
        ]);

        $requisition->update([
            'hm_comments' => $data['hm_comments'] ?? $requisition->hm_comments,
            'hm_recommendation' => $data['hm_recommendation'],
            'hm_forwarded_by' => Auth::id(),
            'hm_forwarded_at' => now(),
        ]);

        return redirect()->route('hiring-manager.requisitions.show', $requisition)
            ->with('success', 'Recommendation forwarded to Admin');
    }
}
