<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ScreeningResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScreeningController extends Controller
{
    public function index()
    {
        // Get applications assigned to this HR staff member OR pending applications not yet screened
        $pendingApplications = Application::with(['applicant.profile', 'job'])
            ->where(function ($query) {
                $query->where('assigned_to', Auth::id())
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status', 'pending')
                            ->whereDoesntHave('screeningResults', function ($q) {
                                $q->where('hr_staff_id', Auth::id());
                            });
                    });
            })
            ->whereDoesntHave('screeningResults', function ($q) {
                $q->where('hr_staff_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        $myScreenings = ScreeningResult::with(['application.applicant.profile', 'application.job'])
            ->where('hr_staff_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'pending_screenings' => Application::where(function ($query) {
                $query->where('assigned_to', Auth::id())
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status', 'pending')
                            ->whereDoesntHave('screeningResults', function ($q) {
                                $q->where('hr_staff_id', Auth::id());
                            });
                    });
            })
                ->whereDoesntHave('screeningResults', function ($q) {
                    $q->where('hr_staff_id', Auth::id());
                })->count(),
            'screened_today' => ScreeningResult::where('hr_staff_id', Auth::id())
                ->whereDate('created_at', Carbon::today())->count(),
            'passed_this_week' => ScreeningResult::where('hr_staff_id', Auth::id())
                ->where('status', 'pass')
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
            'forwarded_to_admin' => ScreeningResult::where('hr_staff_id', Auth::id())
                ->where('forwarded_to_admin', true)->count()
        ];

        return view('hr-staff.screening.index', compact('pendingApplications', 'myScreenings', 'stats'));
    }

    public function screen(Application $application)
    {
        $application->load(['applicant.profile', 'job']);

        $existingScreening = ScreeningResult::where('application_id', $application->id)
            ->where('hr_staff_id', Auth::id())
            ->first();

        if ($existingScreening) {
            return redirect()->route('hr-staff.screening.show', $existingScreening);
        }

        return view('hr-staff.screening.screen', compact('application'));
    }

    public function store(Request $request, Application $application)
    {
        $request->validate([
            'skills_rating' => 'required|integer|min:1|max:10',
            'education_rating' => 'required|integer|min:1|max:10',
            'experience_rating' => 'required|integer|min:1|max:10',
            'communication_rating' => 'required|integer|min:1|max:10',
            'overall_rating' => 'required|integer|min:1|max:10',
            'status' => 'required|in:pass,fail',
            'recommendation' => 'nullable|in:hire,maybe,no-hire',
            'notes' => 'nullable|string|max:1000',
            'forward_to_admin' => 'nullable|boolean'
        ]);

        $screeningResult = ScreeningResult::create([
            'application_id' => $application->id,
            'applicant_id' => $application->applicant_id,
            'hr_staff_id' => Auth::id(),
            'status' => $request->status,
            'result' => $request->status, // Map status to result field
            'screening_type' => 'general',
            'score' => $request->overall_rating,
            'skills_rating' => $request->skills_rating,
            'education_rating' => $request->education_rating,
            'experience_rating' => $request->experience_rating,
            'communication_rating' => $request->communication_rating,
            'overall_rating' => $request->overall_rating,
            'notes' => $request->notes,
            'recommendation' => $request->recommendation,
            'forwarded_to_admin' => $request->forward_to_admin ?? false,
            'screened_at' => Carbon::now()
        ]);

        // Update application status based on screening result
        if ($request->status === 'pass') {
            $application->update(['status' => 'screening']);

            // If forwarded to admin, update application status
            if ($request->forward_to_admin) {
                $application->update([
                    'status' => 'under_review_admin',
                    'forwarded_to_admin' => true,
                    'forwarded_at' => now(),
                    'forwarded_by' => Auth::id()
                ]);
            }
        } else {
            $application->update(['status' => 'denied']);
        }

        $message = 'Screening completed successfully!';
        if ($request->forward_to_admin) {
            $message .= ' Application forwarded to Admin for interview management.';
        }

        return redirect()->route('hr-staff.screening.show', $screeningResult)
            ->with('success', $message);
    }

    public function show(ScreeningResult $screeningResult)
    {
        $screeningResult->load(['application.applicant.profile', 'application.job']);

        return view('hr-staff.screening.show', compact('screeningResult'));
    }

    public function forwardToAdmin(ScreeningResult $screeningResult)
    {
        $screeningResult->update([
            'forwarded_to_admin' => true
        ]);

        // Update application status to be ready for admin review
        $screeningResult->application->update(['status' => 'under_review_admin']);

        return redirect()->back()->with('success', 'Application forwarded to Admin for interview management!');
    }

    public function bulkForward(Request $request)
    {
        $request->validate([
            'screening_ids' => 'required|array',
            'screening_ids.*' => 'exists:screening_results,id'
        ]);

        $count = 0;
        foreach ($request->screening_ids as $screeningId) {
            $screening = ScreeningResult::find($screeningId);
            if ($screening && $screening->hr_staff_id === Auth::id() && $screening->status === 'pass') {
                $screening->update(['forwarded_to_admin' => true]);
                $screening->application->update(['status' => 'under_review_admin']);
                $count++;
            }
        }

        return redirect()->back()->with('success', "{$count} applications forwarded to Admin successfully!");
    }

    public function update(Request $request, ScreeningResult $screeningResult)
    {
        $request->validate([
            'skills_rating' => 'required|integer|min:1|max:10',
            'education_rating' => 'required|integer|min:1|max:10',
            'experience_rating' => 'required|integer|min:1|max:10',
            'overall_rating' => 'required|integer|min:1|max:10',
            'status' => 'required|in:pass,fail',
            'notes' => 'nullable|string|max:1000',
            'recommendation' => 'nullable|in:hire,no-hire,maybe'
        ]);

        $screeningResult->update([
            'skills_rating' => $request->skills_rating,
            'education_rating' => $request->education_rating,
            'experience_rating' => $request->experience_rating,
            'overall_rating' => $request->overall_rating,
            'status' => $request->status,
            'result' => $request->status, // Map status to result field
            'score' => $request->overall_rating,
            'notes' => $request->notes,
            'recommendation' => $request->recommendation
        ]);

        // Update application status
        if ($request->status === 'pass') {
            $screeningResult->application->update(['status' => 'screening']);
        } else {
            $screeningResult->application->update(['status' => 'denied']);
        }

        return redirect()->back()->with('success', 'Screening result updated successfully!');
    }
}


