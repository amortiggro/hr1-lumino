<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Try to authenticate with the web guard (users table)
        if (Auth::guard('web')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::guard('web')->user();

            // Redirect based on user role
            switch ($user->role) {
                case 'admin':
                    return redirect()->intended(route('admin.dashboard'));
                case 'hr_staff':
                    return redirect()->intended(route('hr-staff.dashboard'));
                case 'hiring_manager':
                    return redirect()->intended(route('hiring-manager.dashboard'));
                case 'applicant':
                    return redirect()->intended(route('applicant.dashboard'));
                default:
                    return redirect()->intended('/');
            }
        }

        // Try to authenticate with the applicant guard (applicants table)
        if (Auth::guard('applicant')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            // Applicants always go to applicant dashboard
            return redirect()->intended(route('applicant.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}