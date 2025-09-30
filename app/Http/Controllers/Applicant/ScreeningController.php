<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ScreeningResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScreeningController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        $screeningResults = ScreeningResult::where('applicant_id', $applicant->id)
            ->with(['application.job'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('applicant.screening.index', compact('screeningResults'));
    }

    public function show(ScreeningResult $screening)
    {
        $applicant = Auth::guard('applicant')->user();

        // Ensure the screening belongs to the authenticated applicant
        if ($screening->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('applicant.screening.show', compact('screening'));
    }
}






