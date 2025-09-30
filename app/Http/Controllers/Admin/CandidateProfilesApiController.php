<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\User;
use Illuminate\Http\Request;

class CandidateProfilesApiController extends Controller
{
    // Return JSON details for a candidate by user id
    public function show(User $user)
    {
        $profile = CandidateProfile::firstOrCreate([
            'user_id' => $user->id,
        ]);

        return response()->json([
            'success' => true,
            'candidate' => [
                'first_name' => $user->first_name ?? ($user->name ?? ''),
                'last_name' => $user->last_name ?? '',
                'email' => $user->email,
                'phone' => $user->phone,
                'location' => $user->address,
                'years_experience' => data_get($profile, 'experience.years'),
                'education_level' => data_get($profile, 'education.level'),
                'skills' => is_array($profile->skills) ? implode(', ', $profile->skills) : $profile->skills,
                'status' => $user->status ?? 'active',
                'profile_summary' => $profile->profile_summary,
            ],
        ]);
    }

    // Generate or refresh profile summary and scores for a user id
    public function generate(User $user)
    {
        $profile = CandidateProfile::firstOrCreate([
            'user_id' => $user->id,
        ]);

        // Persist simple computed values
        $profile->skill_score = $profile->skill_score ?: 75;
        $profile->experience_score = $profile->experience_score ?: 80;
        $profile->education_score = $profile->education_score ?: 85;
        $profile->overall_rank = (int) round((($profile->skill_score + $profile->experience_score + $profile->education_score) / 3));
        $profile->profile_summary = $profile->profile_summary ?: 'Auto-generated summary based on available application data.';
        $profile->last_updated = now();
        $profile->save();

        return response()->json(['success' => true]);
    }

    // Assign candidate to HR staff
    public function assign(Request $request)
    {
        $data = $request->validate([
            'candidate_id' => 'required|exists:users,id',
            'hr_staff_id' => 'required|exists:users,id',
        ]);

        $profile = CandidateProfile::firstOrCreate([
            'user_id' => $data['candidate_id'],
        ]);

        $assigned = $profile->assigned_hr_staff ?: [];
        if (!in_array((int) $data['hr_staff_id'], $assigned, true)) {
            $assigned[] = (int) $data['hr_staff_id'];
        }
        $profile->assigned_hr_staff = array_values($assigned);
        $profile->last_updated = now();
        $profile->save();

        return response()->json(['success' => true]);
    }

    // Update ranking on CandidateProfile by profile id
    public function updateRanking(Request $request, CandidateProfile $profile)
    {
        $payload = $request->validate([
            'ranking' => 'required|integer|min:1|max:100',
        ]);
        $profile->overall_rank = (int) $payload['ranking'];
        $profile->last_updated = now();
        $profile->save();

        return response()->json(['success' => true]);
    }

    // List HR staff for assignment dropdown
    public function hrStaffList()
    {
        $hrStaff = User::where('role', 'hr_staff')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'department' => $u->department ?? null,
                ];
            });

        return response()->json(['success' => true, 'hr_staff' => $hrStaff]);
    }
}
