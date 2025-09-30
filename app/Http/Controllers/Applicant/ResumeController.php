<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $profile = $applicant->profile;

        return view('applicant.resume.index', compact('profile'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240'
        ]);

        $applicant = Auth::guard('applicant')->user();

        // Delete old resume if exists
        if ($applicant->profile && $applicant->profile->resume) {
            Storage::disk('public')->delete($applicant->profile->resume);
        }

        // Store new resume
        $path = $request->file('resume')->store('applicant-resumes/' . $applicant->id, 'public');

        // Update or create profile
        $applicant->profile()->updateOrCreate(
            ['applicant_id' => $applicant->id],
            ['resume' => $path]
        );

        return redirect()->route('applicant.resume.index')
            ->with('success', 'Resume uploaded successfully!');
    }

    public function destroy($resume)
    {
        $applicant = Auth::guard('applicant')->user();

        if ($applicant->profile && $applicant->profile->resume) {
            Storage::disk('public')->delete($applicant->profile->resume);

            $applicant->profile->update(['resume' => null]);

            return redirect()->route('applicant.resume.index')
                ->with('success', 'Resume deleted successfully!');
        }

        return redirect()->route('applicant.resume.index')
            ->with('error', 'Resume not found!');
    }
}






