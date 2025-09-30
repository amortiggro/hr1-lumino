<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobSuggestionController extends Controller
{
    public function index()
    {
        $suggestions = JobSuggestion::with('hiringManager')
            ->orderByRaw("FIELD(status, 'pending','approved','rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.job-suggestions.index', compact('suggestions'));
    }

    public function approve(JobSuggestion $suggestion, Request $request)
    {
        $suggestion->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Job suggestion approved.');
    }

    public function reject(JobSuggestion $suggestion, Request $request)
    {
        $data = $request->validate([
            'rejection_reason' => 'required|string|max:2000',
        ]);

        $suggestion->update([
            'status' => 'rejected',
            'approved_by' => null,
            'approved_at' => null,
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return redirect()->back()->with('success', 'Job suggestion rejected.');
    }
}
