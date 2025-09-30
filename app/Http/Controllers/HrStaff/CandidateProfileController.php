<?php

namespace App\Http\Controllers\HrStaff;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\ScreeningResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CandidateProfileController extends Controller
{
    public function index()
    {
        $profiles = CandidateProfile::with(['user.applications.job'])
            ->whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })
            ->orderBy('overall_rank', 'desc')
            ->paginate(20);

        $stats = [
            'total_profiles' => CandidateProfile::whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })->count(),
            'top_candidates' => CandidateProfile::whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })->where('overall_rank', '>=', 8)->count(),
            'average_ranking' => CandidateProfile::whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })->avg('overall_rank') ?? 0,
            'profiles_updated_today' => CandidateProfile::whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })->whereDate('updated_at', Carbon::today())->count()
        ];

        return view('hr-staff.candidate-profiles.index', compact('profiles', 'stats'));
    }

    public function show(CandidateProfile $profile)
    {
        $profile->load(['user.applications.job', 'user.applications.screeningResults.hrStaff']);

        $applications = $profile->user->applications()
            ->whereHas('screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })
            ->with(['job', 'screeningResults.hrStaff'])
            ->get();

        return view('hr-staff.candidate-profiles.show', compact('profile', 'applications'));
    }

    public function generateProfile(Application $application)
    {
        // Check if HR Staff has screened this application
        $screeningResult = $application->screeningResults()
            ->where('hr_staff_id', Auth::id())
            ->first();

        if (!$screeningResult) {
            return redirect()->back()->with('error', 'You must screen this application before generating a profile.');
        }

        // Calculate ranking score based on screening results
        $rankingScore = $this->calculateRankingScore($screeningResult, $application);

        // Create or update candidate profile
        $profile = CandidateProfile::updateOrCreate(
            ['user_id' => $application->applicant_id],
            [
                'skill_score' => $screeningResult->skills_rating,
                'education_score' => $screeningResult->education_rating,
                'experience_score' => $screeningResult->experience_rating,
                'overall_rank' => $rankingScore,
                'last_updated' => Carbon::now()
            ]
        );

        return redirect()->route('hr-staff.candidate-profiles.show', $profile)
            ->with('success', 'Candidate profile generated successfully!');
    }

    public function updateRanking(Request $request, CandidateProfile $profile)
    {
        $request->validate([
            'overall_rank' => 'required|numeric|min:0|max:10',
            'notes' => 'nullable|string|max:1000',
            'tags' => 'nullable|string|max:500'
        ]);

        $profile->update([
            'overall_rank' => $request->overall_rank,
            'last_updated' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Profile ranking updated successfully!');
    }

    public function addNotes(Request $request, CandidateProfile $profile)
    {
        $request->validate([
            'notes' => 'required|string|max:1000'
        ]);

        $currentNotes = $profile->profile_summary ?? '';
        $newNotes = $currentNotes . "\n\n" . Carbon::now()->format('Y-m-d H:i') . " - " . $request->notes;

        $profile->update([
            'profile_summary' => $newNotes,
            'last_updated' => Carbon::now()
        ]);

        return redirect()->back()->with('success', 'Notes added successfully!');
    }

    public function topCandidates()
    {
        $topCandidates = CandidateProfile::with(['user.applications.job'])
            ->whereHas('user.applications.screeningResults', function ($query) {
                $query->where('hr_staff_id', Auth::id());
            })
            ->where('overall_rank', '>=', 8)
            ->orderBy('overall_rank', 'desc')
            ->limit(10)
            ->get();

        return view('hr-staff.candidate-profiles.top-candidates', compact('topCandidates'));
    }

    public function rankingStats()
    {
        $stats = DB::table('candidate_profiles')
            ->join('applications', 'candidate_profiles.user_id', '=', 'applications.applicant_id')
            ->join('screening_results', 'applications.id', '=', 'screening_results.application_id')
            ->where('screening_results.hr_staff_id', Auth::id())
            ->selectRaw('
                AVG(candidate_profiles.overall_rank) as avg_ranking,
                COUNT(CASE WHEN candidate_profiles.overall_rank >= 8 THEN 1 END) as top_candidates,
                COUNT(CASE WHEN candidate_profiles.overall_rank >= 6 AND candidate_profiles.overall_rank < 8 THEN 1 END) as good_candidates,
                COUNT(CASE WHEN candidate_profiles.overall_rank < 6 THEN 1 END) as average_candidates
            ')
            ->first();

        return view('hr-staff.candidate-profiles.ranking-stats', compact('stats'));
    }

    private function calculateRankingScore($screeningResult, $application)
    {
        $baseScore = ($screeningResult->skills_rating + $screeningResult->education_rating +
            $screeningResult->experience_rating + $screeningResult->overall_rating) / 4;

        // Bonus for experience
        if ($application->experience_years >= 5) {
            $baseScore += 0.5;
        } elseif ($application->experience_years >= 3) {
            $baseScore += 0.3;
        }

        // Bonus for education level (assuming higher education = better)
        if (str_contains(strtolower($application->applicant->education ?? ''), 'phd')) {
            $baseScore += 0.5;
        } elseif (str_contains(strtolower($application->applicant->education ?? ''), 'master')) {
            $baseScore += 0.3;
        }

        return min(10, max(0, $baseScore));
    }
}
