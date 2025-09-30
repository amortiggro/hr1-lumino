<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\RequisitionToHire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InterviewSupportController extends Controller
{
    public function index()
    {
        $myInterviews = Interview::with(['application.applicant', 'application.job'])
            ->where('interviewer_id', Auth::id())
            ->orderBy('scheduled_at', 'asc')
            ->paginate(15);

        $allInterviews = Interview::with(['application.applicant', 'application.job', 'interviewer'])
            ->where('status', '!=', 'cancelled')
            ->orderBy('scheduled_at', 'asc')
            ->paginate(15);

        $stats = [
            'my_interviews_today' => Interview::where('interviewer_id', Auth::id())
                ->whereDate('scheduled_at', Carbon::today())->count(),
            'my_interviews_this_week' => Interview::where('interviewer_id', Auth::id())
                ->whereBetween('scheduled_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
                ->count(),
            'pending_confirmation' => Interview::where('interviewer_id', Auth::id())
                ->where('status', 'scheduled')->count(),
            'completed_with_feedback' => InterviewFeedback::where('hr_staff_id', Auth::id())->count(),
            'pending_requisitions' => RequisitionToHire::where('hr_staff_id', Auth::id())
                ->where('status', 'pending')->count(),
            'submitted_requisitions' => RequisitionToHire::where('hr_staff_id', Auth::id())
                ->whereIn('status', ['approved', 'declined'])->count()
        ];

        return view('hr-staff.interview-support.index', compact('myInterviews', 'allInterviews', 'stats'));
    }

    public function show(Interview $interview)
    {
        $interview->load(['application.applicant', 'application.job', 'interviewer', 'feedbacks.hrStaff']);

        $myFeedback = $interview->feedbacks()
            ->where('hr_staff_id', Auth::id())
            ->first();

        return view('hr-staff.interview-support.show', compact('interview', 'myFeedback'));
    }

    public function confirmParticipation(Interview $interview)
    {
        if ($interview->interviewer_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not assigned to this interview.');
        }

        $interview->update(['status' => 'confirmed']);

        return redirect()->back()->with('success', 'Interview participation confirmed!');
    }

    public function completeInterview(Interview $interview)
    {
        if ($interview->interviewer_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not assigned to this interview.');
        }

        $interview->update(['status' => 'completed']);

        return redirect()->back()->with('success', 'Interview marked as completed! You can now submit feedback.');
    }

    public function submitFeedback(Request $request, Interview $interview)
    {
        $request->validate([
            'feedback_type' => 'required|in:technical,behavioral,cultural,overall',
            'rating' => 'required|integer|min:1|max:10',
            'strengths' => 'required|string|max:500',
            'weaknesses' => 'required|string|max:500',
            'recommendation' => 'required|in:hire,no-hire,maybe',
            'notes' => 'nullable|string|max:1000'
        ]);

        // Check if feedback already exists
        $existingFeedback = InterviewFeedback::where('interview_id', $interview->id)
            ->where('hr_staff_id', Auth::id())
            ->first();

        if ($existingFeedback) {
            $existingFeedback->update([
                'feedback_type' => $request->feedback_type,
                'rating' => $request->rating,
                'strengths' => $request->strengths,
                'weaknesses' => $request->weaknesses,
                'recommendation' => $request->recommendation,
                'notes' => $request->notes,
                'submitted_at' => Carbon::now()
            ]);
        } else {
            InterviewFeedback::create([
                'interview_id' => $interview->id,
                'hr_staff_id' => Auth::id(),
                'feedback_type' => $request->feedback_type,
                'rating' => $request->rating,
                'strengths' => $request->strengths,
                'weaknesses' => $request->weaknesses,
                'recommendation' => $request->recommendation,
                'notes' => $request->notes,
                'submitted_at' => Carbon::now()
            ]);
        }

        // Update interview status if it's completed
        if ($interview->status === 'scheduled' || $interview->status === 'confirmed') {
            $interview->update(['status' => 'completed']);
        }

        return redirect()->back()->with('success', 'Interview feedback submitted successfully!');
    }

    public function updateFeedback(Request $request, InterviewFeedback $feedback)
    {
        if ($feedback->hr_staff_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You can only update your own feedback.');
        }

        $request->validate([
            'feedback_type' => 'required|in:technical,behavioral,cultural,overall',
            'rating' => 'required|integer|min:1|max:10',
            'strengths' => 'required|string|max:500',
            'weaknesses' => 'required|string|max:500',
            'recommendation' => 'required|in:hire,no-hire,maybe',
            'notes' => 'nullable|string|max:1000'
        ]);

        $feedback->update([
            'feedback_type' => $request->feedback_type,
            'rating' => $request->rating,
            'strengths' => $request->strengths,
            'weaknesses' => $request->weaknesses,
            'recommendation' => $request->recommendation,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Feedback updated successfully!');
    }

    public function calendar()
    {
        $interviews = Interview::with(['application.applicant', 'application.job'])
            ->where('interviewer_id', Auth::id())
            ->where('status', '!=', 'cancelled')
            ->get()
            ->map(function ($interview) {
                return [
                    'id' => $interview->id,
                    'title' => $interview->application->applicant->name . ' - ' . $interview->application->job->title,
                    'start' => $interview->scheduled_at->format('Y-m-d H:i:s'),
                    'end' => $interview->scheduled_at->addMinutes($interview->duration_minutes)->format('Y-m-d H:i:s'),
                    'status' => $interview->status,
                    'url' => route('hr-staff.interview-support.show', $interview)
                ];
            });

        return view('hr-staff.interview-support.calendar', compact('interviews'));
    }
}







