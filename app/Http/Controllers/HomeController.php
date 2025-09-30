<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'hr_staff':
                    return redirect()->route('hr-staff.dashboard');
                case 'applicant':
                    return redirect()->route('applicant.dashboard');
                default:
                    return redirect()->route('login');
            }
        }

        return redirect()->route('login');
    }
}









