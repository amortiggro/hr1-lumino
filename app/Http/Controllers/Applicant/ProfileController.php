<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ApplicantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $applicant = Auth::guard('applicant')->user();
        $profile = $applicant->profile;

        return view('applicant.profile.show', compact('applicant', 'profile'));
    }

    public function edit()
    {
        $applicant = Auth::guard('applicant')->user();
        $profile = $applicant->profile;

        return view('applicant.profile.edit', compact('applicant', 'profile'));
    }

    public function update(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('applicants')->ignore($applicant->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'skills' => 'nullable|string',
            'education' => 'nullable|string',
            'experience' => 'nullable|string',
            'summary' => 'nullable|string',
            'linkedin_url' => 'nullable|url',
            'portfolio_url' => 'nullable|url',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'cover_letter' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Update applicant basic info
        $applicant->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        // Handle resume upload
        $resumePath = null;
        if ($request->hasFile('resume')) {
            if ($applicant->profile && $applicant->profile->resume) {
                Storage::disk('public')->delete($applicant->profile->resume);
            }
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        // Handle cover letter upload
        $coverLetterPath = null;
        if ($request->hasFile('cover_letter')) {
            if ($applicant->profile && $applicant->profile->cover_letter) {
                Storage::disk('public')->delete($applicant->profile->cover_letter);
            }
            $coverLetterPath = $request->file('cover_letter')->store('cover-letters', 'public');
        }

        // Update or create profile
        $profileData = [
            'skills' => $request->skills,
            'education' => $request->education,
            'experience' => $request->experience,
            'summary' => $request->summary,
            'linkedin_url' => $request->linkedin_url,
            'portfolio_url' => $request->portfolio_url,
        ];

        if ($resumePath) {
            $profileData['resume'] = $resumePath;
        }

        if ($coverLetterPath) {
            $profileData['cover_letter'] = $coverLetterPath;
        }

        if ($applicant->profile) {
            $applicant->profile->update($profileData);
        } else {
            $applicant->profile()->create($profileData);
        }

        return redirect()->route('applicant.profile.show')->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $applicant = Auth::guard('applicant')->user();

        if (!Hash::check($request->current_password, $applicant->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $applicant->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }

    /**
     * View applicant profile for admin/HR staff
     */
    public function viewApplicantProfile($applicationId)
    {
        // Find the application
        $application = \App\Models\Application::findOrFail($applicationId);

        // Get the applicant and their profile
        $applicant = $application->applicant;
        $profile = $applicant->profile;

        // Return the same view as the applicant profile, but in read-only mode
        return view('applicant.profile.show', compact('applicant', 'profile'));
    }

    /**
     * Get applicant profile data for AJAX requests (modal)
     */
    public function getProfileData($applicationId)
    {
        try {
            // Find the application
            $application = \App\Models\Application::findOrFail($applicationId);

            // Get the applicant and their profile
            $applicant = $application->applicant;
            $profile = $applicant->profile;

            return response()->json([
                'success' => true,
                'applicant' => $applicant,
                'profile' => $profile
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading profile data: ' . $e->getMessage()
            ], 500);
        }
    }
}
