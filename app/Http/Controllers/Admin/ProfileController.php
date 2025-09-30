<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function settings()
    {
        $user = Auth::user();
        return view('admin.profile-settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            'current_password.required_with' => 'Current password is required when setting a new password.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.confirmed' => 'Password confirmation does not match.',
            'profile_picture.max' => 'Profile picture must be less than 2MB.',
        ]);

        // Update basic information
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Debug: Log the file details
            $file = $request->file('profile_picture');
            \Log::info('Admin profile picture upload attempt', [
                'user_id' => $user->id,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_type' => $file->getMimeType(),
                'is_valid' => $file->isValid()
            ]);

            // Delete old profile picture if exists
            if ($user->profile_picture) {
                Storage::delete($user->profile_picture);
                \Log::info('Deleted old admin profile picture', ['path' => $user->profile_picture]);
            }

            // Store new profile picture
            $path = $file->store('profile-pictures', 'public');
            $user->profile_picture = $path;

            // Debug: Log the path for troubleshooting
            \Log::info('Admin profile picture uploaded successfully', [
                'user_id' => $user->id,
                'path' => $path,
                'full_url' => Storage::url($path),
                'file_exists' => Storage::disk('public')->exists($path)
            ]);
        } else {
            \Log::info('No admin profile picture file in request');
        }

        // Handle password change
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('admin.profile-settings')->with('success', 'Profile updated successfully');
    }
}
