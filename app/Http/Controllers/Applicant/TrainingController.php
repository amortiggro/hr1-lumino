<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ApplicantTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $trainings = ApplicantTraining::where('applicant_id', $applicant->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('applicant.training.index', compact('trainings'));
    }

    public function show(ApplicantTraining $training)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the training belongs to the authenticated applicant
        if ($training->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('applicant.training.show', compact('training'));
    }

    public function completeModule(Request $request, ApplicantTraining $training)
    {
        $request->validate([
            'completion_notes' => 'nullable|string|max:1000'
        ]);

        $applicant = Auth::guard('applicant')->user();

        // Ensure the training belongs to the authenticated applicant
        if ($training->applicant_id !== $applicant->id) {
            abort(403);
        }

        $training->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completion_notes' => $request->completion_notes
        ]);

        return redirect()->route('applicant.training.show', $training)
            ->with('success', 'Training module completed successfully!');
    }
}






