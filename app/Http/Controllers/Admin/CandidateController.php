<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = User::where('role', 'applicant')
            ->withCount('applications')
            ->latest()
            ->paginate(15);

        return view('admin.candidates.index', compact('candidates'));
    }

    public function show(User $candidate)
    {
        $candidate->load(['applications.job', 'applications.interviews']);
        return view('admin.candidates.show', compact('candidate'));
    }

    public function applications(User $candidate)
    {
        $applications = Application::where('applicant_id', $candidate->id)
            ->with(['job', 'interviews.interviewer'])
            ->recent()
            ->paginate(10);

        return view('admin.candidates.applications', compact('candidate', 'applications'));
    }

    public function updateStatus(Request $request, User $candidate)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive,blacklisted',
            'notes' => 'nullable|string',
        ]);

        $candidate->update($validated);

        return redirect()->route('admin.candidates.show', $candidate)
            ->with('success', 'Candidate status updated successfully!');
    }
}









