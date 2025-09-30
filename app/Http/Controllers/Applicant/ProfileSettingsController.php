<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileSettingsController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        return view('applicant.profile-settings.index', compact('applicant'));
    }

    public function update(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('applicants')->ignore($applicant->id)],
            'phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update basic information
        $applicant->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // Handle password change
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $applicant->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $applicant->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($applicant->profile_picture) {
                Storage::disk('public')->delete($applicant->profile_picture);
            }

            $profilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');
            $applicant->update(['profile_picture' => $profilePicturePath]);

            return back()->with('success', 'Profile settings updated successfully!')->with('profile_updated', true);
        }

        return back()->with('success', 'Profile settings updated successfully!');
    }
}
