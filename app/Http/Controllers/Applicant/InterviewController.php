<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterviewController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $interviews = Interview::where('applicant_id', $applicant->id)
            ->with(['application.job'])
            ->orderBy('scheduled_at', 'asc')
            ->get();

        return view('applicant.interviews.index', compact('interviews'));
    }

    public function show(Interview $interview)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the interview belongs to the authenticated applicant
        if ($interview->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('applicant.interviews.show', compact('interview'));
    }

    public function confirmAttendance(Interview $interview)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the interview belongs to the authenticated applicant
        if ($interview->applicant_id !== $applicant->id) {
            abort(403);
        }

        $interview->update([
            'applicant_confirmed' => true,
            'confirmed_at' => now()
        ]);

        return redirect()->route('applicant.interviews.show', $interview)
            ->with('success', 'Interview attendance confirmed successfully!');
    }
}
