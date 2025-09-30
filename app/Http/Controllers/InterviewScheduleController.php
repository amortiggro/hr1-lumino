<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class InterviewScheduleController extends Controller
{
    public function autoScheduleInterview(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'application_id' => 'required|integer',
        ]);

        try {
            // Fast AI scheduling (simulated)
            $aiDecision = "AI-generated interview schedule for {$request->name} on {$request->date} at {$request->time}. Duration: 60 minutes. Location: Virtual Meeting Room. Status: Scheduled successfully.";

            // Combine date and time
            $scheduledAt = $request->date . ' ' . $request->time;

            // Save to database using existing table structure
            DB::table('interview_schedules')->insert([
                'application_id' => $request->application_id,
                'interviewer_id' => 1, // Default interviewer ID - you might want to pass this as a parameter
                'scheduled_at' => $scheduledAt,
                'type' => $this->selectRandomInterviewType(),
                'location' => 'Virtual Meeting',
                'notes' => $aiDecision,
                'status' => 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', "Interview scheduled successfully for {$request->name} on {$request->date} at {$request->time}");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to schedule interview: ' . $e->getMessage());
        }
    }

    /**
     * Select a random interview type for variety
     */
    private function selectRandomInterviewType()
    {
        $interviewTypes = [
            'video',
            'phone',
            'in-person',
            'panel'
        ];

        return $interviewTypes[array_rand($interviewTypes)];
    }
}
