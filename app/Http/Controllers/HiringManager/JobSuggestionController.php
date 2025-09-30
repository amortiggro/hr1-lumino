<?php

namespace App\Http\Controllers\HiringManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobSuggestion;

class JobSuggestionController extends Controller
{
    public function index()
    {
        $suggestions = JobSuggestion::where('hiring_manager_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('hiring-manager.suggestions.index', compact('suggestions'));
    }

    public function create()
    {
        return view('hiring-manager.suggestions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
        ]);

        $suggestion = JobSuggestion::create([
            'hiring_manager_id' => Auth::id(),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('hiring-manager.suggestions.index')
            ->with('success', 'Job suggestion created and pending. You can forward to Admin when ready.');
    }

    public function forwardToAdmin(JobSuggestion $suggestion)
    {
        $this->authorizeSuggestion($suggestion);

        $suggestion->update([
            'status' => 'pending',
            'forwarded_at' => now(),
        ]);

        // Here you can dispatch notifications/events to Admins if notification system exists

        return redirect()->route('hiring-manager.suggestions.index')
            ->with('success', 'Suggestion forwarded to Admin for approval.');
    }

    private function authorizeSuggestion(JobSuggestion $suggestion): void
    {
        if ($suggestion->hiring_manager_id !== Auth::id()) {
            abort(403);
        }
    }
}
