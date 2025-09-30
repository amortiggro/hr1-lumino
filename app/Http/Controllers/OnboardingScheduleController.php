<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class OnboardingScheduleController extends Controller
{
    public function autoScheduleOnboarding(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'application_id' => 'required|integer',
        ]);

        try {
            // Fast AI scheduling (simulated)
            $aiDecision = "AI-generated onboarding schedule for {$request->name} on {$request->date} at {$request->time}. Duration: 1 day. Location: Office. Status: Scheduled successfully.";

            // Combine date and time
            $startDate = $request->date . ' ' . $request->time;
            $endDate = date('Y-m-d H:i:s', strtotime($startDate . ' +1 day'));

            // Save to database using existing table structure
            DB::table('onboarding_schedules')->insert([
                'application_id' => $request->application_id,
                'employee_name' => $request->name,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'duration_days' => 1,
                'status' => 'pending',
                'scheduled_by' => 1, // Default user ID - you might want to pass this as a parameter
                'assigned_hr_staff' => 1, // Default HR staff ID - you might want to pass this as a parameter
                'ai_generated' => true,
                'priority' => 'medium',
                'department' => 'General',
                'position' => 'New Employee',
                'onboarding_type' => 'standard',
                'notes' => $aiDecision,
                'conflicts_resolved' => false,
                'completion_percentage' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', "Onboarding scheduled successfully for {$request->name} on {$request->date} at {$request->time}");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to schedule onboarding: ' . $e->getMessage());
        }
    }
}
