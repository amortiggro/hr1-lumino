<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrStaffRole
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'hr_staff') {
            return redirect()->route('dashboard')->with('error', 'Access denied. HR Staff role required.');
        }

        return $next($request);
    }
}







