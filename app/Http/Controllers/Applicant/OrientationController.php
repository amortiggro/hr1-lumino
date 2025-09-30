<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\OrientationTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrientationController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $orientations = OrientationTracking::where('applicant_id', $applicant->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('applicant.orientation.index', compact('orientations'));
    }

    public function show(OrientationTracking $orientation)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the orientation belongs to the authenticated applicant
        if ($orientation->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('applicant.orientation.show', compact('orientation'));
    }
}






